<?php
namespace Piomat\Component\Piomat\Site\View\Cart;
defined('_JEXEC') or die;
use Joomla\CMS\MVC\View\HtmlView as Base;
class HtmlView extends Base
{
    public $items, $cart, $form;

    public function display($tpl = null)
    {
        $model = $this->getModel();
        $this->items = $model->getCartItems();
        $this->cart = $model->getCart();
        $this->form = $model->getForm();
        parent::display($tpl);
    }
}
