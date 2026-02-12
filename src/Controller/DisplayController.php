<?php

namespace Joomla\Component\Crm\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\Component\Crm\Site\View\Company\HtmlView;
use Joomla\Component\Crm\Site\Model\CompanyModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\Component\Crm\Site\Service\StageManager;

class DisplayController extends BaseController
{
  public function display($cachable = false, $urlparams = [])
  {
    $view = new HtmlView();
    $model = new CompanyModel();
    $view->setModel($model, true);
    $view->setLayout('default');
    return $view->display();
  }

  public function nextStage()
  {
    $this->checkToken();

    $app   = Factory::getApplication();
    $input = $app->input;
    $id    = $input->getInt('id');

    $model = new CompanyModel();
    $item  = $model->getItem($id);

    if (!$item) {
      $app->enqueueMessage('Компания не найдена', 'error');
      return $this->setRedirect('index.php?option=com_crm');
    }

    $stageManager = new StageManager();
    $currentStage = $item->current_stage;
    $nextStage    = $stageManager->getNextStage($currentStage);
    
    // Базовое сообщение для истории
    $eventNote = "Переход на стадию: " . $nextStage;

    // --- РЕАЛИЗАЦИЯ УСЛОВИЙ ИЗ ТЗ (Acceptance Criteria) ---

    switch ($nextStage) {
      case 'contact_attempt':
        $eventNote = "Выполнена попытка контакта с компанией";
        break;

      case 'lpr_talk':
        $comment = $input->getString('lpr_comment');
        if (empty($comment)) {
          $app->enqueueMessage('Необходим комментарий к разговору с ЛПР!', 'error');
          return $this->setRedirect('index.php?option=com_crm&view=company&id=' . $id);
        }
        $eventNote = "Разговор с ЛПР. Комментарий: " . $comment;
        break;

      case 'discovery_filled':
        $eventNote = "Заполнена анкета Дискавери (Discovery)";
        break;

			case 'demo_planned':
				$date = $input->getString('demo_date');
				$time = $input->getString('demo_time');

				if (empty($date) || empty($time)) {
					$app->enqueueMessage('Необходимо указать и дату, и время демо!', 'error');
					return $this->setRedirect('index.php?option=com_crm&view=company&id=' . $id);
				}

				// Склеиваем дату и время для красивой записи в лог
				$eventNote = "Демо запланировано на: " . $date . " в " . $time;
				break;

      case 'demo_done':
        $eventNote = "Демонстрация продукта успешно проведена";
        break;

      case 'invoice_sent':
        $eventNote = "Счёт сформирован и отправлен клиенту";
        break;

      case 'payment_received':
        // Здесь мы мокируем интеграцию с банком
        $eventNote = "Оплата подтверждена (Mock-интеграция с банком: OK)";
        break;

      case 'first_id_issued':
        $eventNote = "Выдано первое удостоверение. Процесс завершен.";
        break;
    }

    // --- ОБНОВЛЕНИЕ БАЗЫ ---
    $db = Factory::getContainer()->get('DatabaseDriver');
    
    // 1. Смена стадии
    $query = $db->getQuery(true);
    $query->update($db->quoteName('#__crm_companies'))
      ->set($db->quoteName('current_stage') . ' = ' . $db->quote($nextStage))
      ->where($db->quoteName('id') . ' = ' . (int) $id);
    $db->setQuery($query);
    $db->execute();

    // 2. Запись события в историю
    $this->logEvent($id, $eventNote);

    $app->enqueueMessage("Событие зафиксировано: " . $nextStage, 'message');
    $this->setRedirect('index.php?option=com_crm&view=company&id=' . $id);
  }

  private function logEvent($companyId, $message)
  {
    $db = Factory::getContainer()->get('DatabaseDriver');
    $query = $db->getQuery(true);
    $query->insert($db->quoteName('#__crm_events'))
      ->columns([$db->quoteName('company_id'), $db->quoteName('event_text')])
      ->values((int)$companyId . ', ' . $db->quote($message));
    $db->setQuery($query);
    $db->execute();
  }

	public function reject()
	{
		$this->checkToken();

		$app   = Factory::getApplication();
		$input = $app->input;
		$id    = $input->getInt('id');
		$reason = $input->getString('reject_reason');

		if (empty($reason)) {
			$app->enqueueMessage('Пожалуйста, укажите причину отказа!', 'error');
			return $this->setRedirect('index.php?option=com_crm&view=company&id=' . $id);
		}

		$db = Factory::getContainer()->get('DatabaseDriver');

		// Обновляем стадию на rejected
		$query = $db->getQuery(true);
		$query->update($db->quoteName('#__crm_companies'))
			->set($db->quoteName('current_stage') . ' = ' . $db->quote('rejected'))
			->where($db->quoteName('id') . ' = ' . (int) $id);

		$db->setQuery($query);
		$db->execute();

		// Логируем причину в историю
		$this->logEvent($id, "СДЕЛКА ПРЕРВАНА. Причина: " . $reason);

		$app->enqueueMessage('Статус изменен на: ОТКАЗ', 'warning');
		$this->setRedirect('index.php?option=com_crm&view=company&id=' . $id);
	}
}