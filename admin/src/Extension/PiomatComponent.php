<?php
namespace Piomat\Component\Piomat\Administrator\Extension;
defined('_JEXEC') or die;
use Joomla\CMS\Component\Router\RouterServiceInterface;
use Joomla\CMS\Component\Router\RouterServiceTrait;
use Joomla\CMS\Extension\MVCComponent;

class PiomatComponent extends MVCComponent implements RouterServiceInterface
{
    use RouterServiceTrait;
}
