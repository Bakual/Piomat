<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
$app = Factory::getApplication();
?>
<form method="post" action="<?= Route::_('index.php?option=com_piomat') ?>" class="row g-2 mb-3">
  <?php foreach (['from' => Text::_('COM_PIOMAT_PICKUP'), 'to' => Text::_('COM_PIOMAT_RETURN')] as $key => $label) : ?>
    <label class="col-sm-4"><?= $label ?><input type="date" class="form-control" name="<?= $key ?>" value="<?= htmlspecialchars((string) $app->getUserState('com_piomat.' . $key)) ?>" min="<?= date('Y-m-d') ?>" required></label>
  <?php endforeach; ?>
  <div class="col-sm-4 align-self-end"><button class="btn btn-secondary"><?= Text::_('COM_PIOMAT_APPLY_PERIOD') ?></button></div>
  <input type="hidden" name="task" value="cart.period">
  <input type="hidden" name="return" value="<?= base64_encode(Uri::getInstance()->toString()) ?>">
  <?= HTMLHelper::_('form.token') ?>
</form>
