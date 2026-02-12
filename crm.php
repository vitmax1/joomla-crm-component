<?php
defined('_JEXEC') or die;
header('Content-Type: text/html; charset=utf-8');
use Joomla\CMS\Factory;

require_once __DIR__ . '/src/Controller/DisplayController.php';
require_once __DIR__ . '/src/Model/CompanyModel.php';
require_once __DIR__ . '/src/View/Company/HtmlView.php';
require_once __DIR__ . '/src/Service/StageManager.php';

// Конфигурация для контроллера, чтобы он знал префиксы наших классов
$config = [
	'base_path' => __DIR__,
	'name' => 'crm'
];

$controller = new \Joomla\Component\Crm\Site\Controller\DisplayController($config);
$controller->execute(Factory::getApplication()->input->get('task'));
$controller->redirect();
