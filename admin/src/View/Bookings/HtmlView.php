<?php
namespace Piomat\Component\Piomat\Administrator\View\Bookings;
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
        ToolbarHelper::title(Text::_('COM_PIOMAT_TITLE_BOOKINGS'));
        if (ContentHelper::getActions('com_piomat')->get('core.admin')) {
            ToolbarHelper::preferences('com_piomat');
        }
        parent::display($tpl);
    }
}
