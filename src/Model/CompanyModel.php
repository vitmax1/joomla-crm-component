<?php

namespace Joomla\Component\Crm\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ItemModel;
use Joomla\CMS\Factory;

class CompanyModel extends ItemModel
{
	public function getItem($pk = null)
	{
		$db = Factory::getContainer()->get('DatabaseDriver');

		$db->setQuery("SET NAMES 'utf8mb4'");
		$db->execute();

		$query = $db->getQuery(true);

		$query->select('*')
			->from($db->quoteName('#__crm_companies'))
			->where($db->quoteName('id') . ' = 1');

		$db->setQuery($query);
		$item = $db->loadObject();

		// Небольшая заглушка на случай, если в базе пусто
		if (!$item) {
			$item = new \stdClass();
			$item->id = 0;
			$item->name = 'Компания не найдена';
			$item->current_stage = 'N0';
		}

		return $item;
	}
	
	public function getEvents($companyId)
	{
		$db = Factory::getContainer()->get('DatabaseDriver');
		$query = $db->getQuery(true);

		$query->select('*')
			->from($db->quoteName('#__crm_events'))
			->where($db->quoteName('company_id') . ' = ' . (int) $companyId)
			->order($db->quoteName('created_at') . ' DESC');

		$db->setQuery($query);
		return $db->loadObjectList();
	}
}
