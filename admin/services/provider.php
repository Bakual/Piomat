<?php
defined('_JEXEC') or die;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Piomat\Component\Piomat\Administrator\Extension\PiomatComponent;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->registerServiceProvider(new MVCFactory('\\Piomat\\Component\\Piomat'));
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Piomat\\Component\\Piomat'));
        $container->registerServiceProvider(new RouterFactory('\\Piomat\\Component\\Piomat'));
        $container->set(ComponentInterface::class, function (Container $c) {
            $component = new PiomatComponent($c->get(ComponentDispatcherFactoryInterface::class));
            $component->setMVCFactory($c->get(MVCFactoryInterface::class));
            $component->setRouterFactory($c->get(RouterFactoryInterface::class));
            return $component;
        });
    }
};
