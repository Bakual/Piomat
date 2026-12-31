<?php
namespace Piomat\Component\Piomat\Administrator\View\Item;
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as Base;
use Joomla\CMS\Toolbar\ToolbarHelper;
class HtmlView extends Base
{
    public $form, $item;

    public function display($tpl = null)
    {
        $this->form = $this->getModel()->getForm();
        $this->item = $this->getModel()->getItem();
        Factory::getApplication()->getInput()->set('hidemainmenu', true);
        ToolbarHelper::title(Text::_('COM_PIOMAT_TITLE_ITEM'));
        ToolbarHelper::apply('item.apply');
        ToolbarHelper::save('item.save');
        ToolbarHelper::save2new('item.save2new');
        ToolbarHelper::cancel('item.cancel');
        parent::display($tpl);
    }
}
