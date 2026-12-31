<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
$app = Factory::getApplication();
$from = (string) $app->getUserState('com_piomat.from');
$to = (string) $app->getUserState('com_piomat.to');
$valid = Rental::validPeriod($from, $to);
$days = $valid ? Rental::days($from, $to) : 1;
$total = 0;
$esc = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<form method="post" action="<?= Route::_('index.php?option=com_piomat') ?>">
  <div class="table-responsive"><table class="table">
    <thead><tr><th><?= Text::_('COM_PIOMAT_MATERIAL') ?></th><th><?= $valid ? Text::sprintf('COM_PIOMAT_PRICE_FOR', $days) : Text::_('COM_PIOMAT_PRICE_PER_DAY') ?></th><th><?= Text::_('COM_PIOMAT_FREE') ?></th><th><?= Text::_('COM_PIOMAT_QUANTITY') ?></th></tr></thead>
    <tbody>
    <?php foreach ($displayData['items'] as $item) :
        $free = $valid ? Rental::available($item, $from, $to) : (int) $item->stock;
        $qty = $displayData['cart'][$item->id] ?? 0;
        $total += $qty ? Rental::price($item, $days, $qty) : 0; ?>
      <tr>
        <td><?php if ($item->image) : ?><img src="<?= Uri::root() . $esc(strtok($item->image, '#')) ?>" alt="" loading="lazy" class="float-start me-2 img-thumbnail" style="width:90px"><?php endif; ?>
          <strong><?= $esc($item->name) ?></strong><br><small><?= $esc($item->category) ?></small><br><small><?= $esc($item->description) ?></small></td>
        <td>CHF <?= number_format(Rental::price($item, $days), 2) ?></td>
        <td><?= $valid ? $free : '–' ?></td>
        <td><input type="number" class="form-control" name="qty[<?= (int) $item->id ?>]" min="0" max="<?= max($free, $qty) ?>" value="<?= (int) $qty ?>" aria-label="<?= Text::_('COM_PIOMAT_QUANTITY') ?> <?= $esc($item->name) ?>"></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php if (!empty($displayData['total']) && $valid) : ?><p><strong>Total: CHF <?= number_format($total, 2) ?></strong></p><?php endif; ?>
  <button class="btn btn-primary"><?= Text::_('COM_PIOMAT_UPDATE_CART') ?></button>
  <input type="hidden" name="task" value="cart.update">
  <input type="hidden" name="return" value="<?= base64_encode(Uri::getInstance()->toString()) ?>">
  <?= HTMLHelper::_('form.token') ?>
</form>
