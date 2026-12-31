<?php
namespace Piomat\Component\Piomat\Site\Controller;
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
class CartController extends BaseController
{
    private function back(string $msg, string $type = 'message')
    {
        $return = base64_decode($this->input->post->getBase64('return', ''));
        $url = $return && Uri::isInternal($return) ? $return : Route::_('index.php?option=com_piomat&view=cart', false);
        return $this->setRedirect($url, $msg, $type);
    }

    public function period()
    {
        $this->checkToken();
        $from = $this->input->post->getString('from', '');
        $to = $this->input->post->getString('to', '');
        if (!Rental::validPeriod($from, $to)) {
            return $this->back(Text::_('COM_PIOMAT_CHECK_PERIOD'), 'warning');
        }
        $this->app->setUserState('com_piomat.from', $from);
        $this->app->setUserState('com_piomat.to', $to);
        return $this->back(Text::_('COM_PIOMAT_PERIOD_SAVED'));
    }

    public function update()
    {
        $this->checkToken();
        $this->getModel('Cart')->setQuantities($this->input->post->get('qty', [], 'array'));
        return $this->back(Text::_('COM_PIOMAT_CART_UPDATED'));
    }

    public function submit()
    {
        $this->checkToken();
        $model = $this->getModel('Cart');
        $data = $this->input->post->get('jform', [], 'array');
        $this->app->setUserState('com_piomat.booking.data', $data);
        $valid = $model->validate($model->getForm(), $data);
        if ($valid === false) {
            foreach ($model->getErrors() as $error) {
                $this->app->enqueueMessage($error instanceof \Exception ? $error->getMessage() : $error, 'warning');
            }
            return $this->back('');
        }
        try {
            $id = $model->submit($valid);
        } catch (\RuntimeException $e) {
            return $this->back($e->getMessage(), 'warning');
        }
        $this->app->setUserState('com_piomat.booking.data', null);
        return $this->back(Text::sprintf('COM_PIOMAT_THANKS', $id));
    }
}
