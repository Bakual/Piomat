<?php
namespace Piomat\Component\Piomat\Administrator\View\Items;
defined('_JEXEC') or die;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as Base;
use Joomla\CMS\Toolbar\ToolbarHelper;
class HtmlView extends Base
{
    public $items, $pagination, $state, $filterForm, $activeFilters;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        $this->items = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state = $model->getState();
        $this->filterForm = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        ToolbarHelper::title(Text::_('COM_PIOMAT_TITLE_ITEMS'));
        $can = ContentHelper::getActions('com_piomat');
        if ($can->get('core.create')) {
            ToolbarHelper::addNew('item.add');
            ToolbarHelper::custom('import', 'download', '', 'COM_PIOMAT_IMPORT', false);
        }
        if ($can->get('core.edit.state')) {
            ToolbarHelper::publish('items.publish', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::unpublish('items.unpublish', 'JTOOLBAR_UNPUBLISH', true);
        }
        if ($can->get('core.delete')) {
            ToolbarHelper::deleteList('COM_PIOMAT_CONFIRM_DELETE', 'items.delete');
        }
        if ($can->get('core.admin') || $can->get('core.options')) {
            ToolbarHelper::preferences('com_piomat');
        }
        parent::display($tpl);
    }
}
