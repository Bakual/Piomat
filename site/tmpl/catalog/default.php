<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
$layouts = JPATH_COMPONENT . '/layouts';
?>
<h2><?= Text::_('COM_PIOMAT_CATALOG') ?></h2>
<p><a class="btn btn-success" href="<?= Route::_('index.php?option=com_piomat&view=cart') ?>"><?= Text::sprintf('COM_PIOMAT_CART_COUNT', count($this->cart)) ?></a></p>
<?= LayoutHelper::render('period', [], $layouts) ?>
<p><?= Text::_('COM_PIOMAT_DISCOUNT_INFO') ?>: <?= $this->escape(Rental::discounts()) ?></p>
<form action="<?= $this->escape(Route::_('index.php?option=com_piomat&view=catalog')) ?>" method="post" name="adminForm" id="adminForm">
  <?= LayoutHelper::render('joomla.searchtools.default', ['view' => $this]) ?>
</form>
<?= LayoutHelper::render('items', ['items' => $this->items, 'cart' => $this->cart], $layouts) ?>
<?= $this->pagination->getPagesLinks() ?>
