<?php

namespace Joomla\Component\Crm\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

class Provider implements ServiceProviderInterface
{
	public function register(Container $container)
	{
		$container->registerServiceProvider(new MVCFactory('\\Joomla\\Component\\Crm\\Site'));
		$container->registerServiceProvider(new ComponentDispatcherFactory('\\Joomla\\Component\\Crm\\Site'));
	}
}
