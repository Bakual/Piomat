<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
$layouts = JPATH_COMPONENT . '/layouts';
Factory::getApplication()->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');
?>
<h2><?= Text::_('COM_PIOMAT_CART') ?></h2>
<p><a href="<?= Route::_('index.php?option=com_piomat&view=catalog') ?>"><?= Text::_('COM_PIOMAT_BACK') ?></a></p>
<?= LayoutHelper::render('period', [], $layouts) ?>
<?php if (!$this->items) : ?>
  <p><?= Text::_('COM_PIOMAT_CART_EMPTY') ?></p>
<?php else : ?>
  <?= LayoutHelper::render('items', ['items' => $this->items, 'cart' => $this->cart, 'total' => true], $layouts) ?>
  <form method="post" action="<?= Route::_('index.php?option=com_piomat') ?>" class="form-validate mt-4">
    <?= $this->form->renderFieldset('booking') ?>
    <p><?= Text::_('COM_PIOMAT_PICKUP_INFO') ?> <?= Text::_('COM_PIOMAT_PAYMENT') ?></p>
    <button class="btn btn-success"><?= Text::_('COM_PIOMAT_SUBMIT') ?></button>
    <input type="hidden" name="task" value="cart.submit">
    <?= HTMLHelper::_('form.token') ?>
  </form>
<?php endif; ?>
