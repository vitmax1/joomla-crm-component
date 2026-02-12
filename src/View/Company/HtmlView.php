<?php

namespace Joomla\Component\Crm\Site\View\Company;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;

class HtmlView extends BaseHtmlView
{
	public function display($tpl = null)
	{
		// 1. Получаем основные данные компании
		$this->item = $this->get('Item');

		// Проверка на ошибки
		if (empty($this->item)) {
			throw new \Exception('Компания не найдена', 404);
		}

		// 2. ПОЛУЧАЕМ ИСТОРИЮ СОБЫТИЙ
		// Обращаемся к модели и вызываем метод getEvents, который мы создали ранее
		$model = $this->getModel();
		$this->events = $model->getEvents($this->item->id);

		// Установка путей к шаблонам (если это еще не сделано в системных настройках)
		$this->_addPath('template', JPATH_SITE . '/components/com_crm/tmpl/company');

		return parent::display($tpl);
	}
}
