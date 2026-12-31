<?php
namespace Piomat\Component\Piomat\Site\View\Catalog;
defined('_JEXEC') or die;
use Joomla\CMS\MVC\View\HtmlView as Base;
use Joomla\CMS\Factory;
class HtmlView extends Base
{
    public $items, $pagination, $state, $filterForm, $activeFilters, $cart;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        $this->items = $model->getItems();
        $this->pagination = $model->getPagination();
        $this->state = $model->getState();
        $this->filterForm = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        $this->cart = (array) Factory::getApplication()->getUserState('com_piomat.cart', []);
        parent::display($tpl);
    }
}
