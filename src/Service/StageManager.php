<?php

namespace Joomla\Component\Crm\Site\Service;

if (!defined('_JEXEC') && php_sapi_name() !== 'cli') {
	die('Restricted access');
}

class StageManager
{
	// Твой новый список стадий
	private $stages = [
		'Ice',
		'Touched',
		'Aware',
		'Interested',
		'demo_planned',
		'Demo_done',
		'Committed',
		'Customer',
		'Activated'
	];

	public function getNextStage($currentStage)
	{
		$stages = [
			'ice'                => 'contact_attempt',      // попытка контакта
			// 'ice'                => 'lost',      // попытка контакта
			'contact_attempt'    => 'lpr_talk',             // разговор с ЛПР
			'lpr_talk'           => 'discovery_filled',     // заполнение дискавери
			'discovery_filled'   => 'demo_planned',         // планирование демо
			'demo_planned'       => 'demo_done',            // демо проведено
			'demo_done'          => 'invoice_sent',         // счёт выставлен
			'invoice_sent'       => 'payment_received',     // оплата получена
			'payment_received'   => 'first_id_issued',       // первое удостоверение выдано
			'rejected'           => 'rejected'
		];

		return $stages[$currentStage] ?? 'ice';
	}

	public function getAllStages()
	{
		return $this->stages;
	}
}
