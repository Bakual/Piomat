<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
HTMLHelper::_('behavior.multiselect');
$order = $this->state->get('list.ordering');
$dir = $this->state->get('list.direction');
$sort = fn ($label, $col) => HTMLHelper::_('searchtools.sort', $label, $col, $dir, $order);
?>
<form action="<?= Route::_('index.php?option=com_piomat&view=bookings') ?>" method="post" name="adminForm" id="adminForm">
<?= LayoutHelper::render('joomla.searchtools.default', ['view' => $this]) ?>
<table class="table table-striped">
<thead><tr><th><?= $sort(Text::_('COM_PIOMAT_NO'), 'a.id') ?></th><th><?= $sort(Text::_('COM_PIOMAT_PICKUP'), 'a.date_from') ?></th><th><?= $sort(Text::_('COM_PIOMAT_CUSTOMER'), 'a.name') ?></th><th><?= Text::_('COM_PIOMAT_MATERIAL') ?></th><th><?= $sort('CHF', 'a.total') ?></th><th><?= $sort('Status', 'a.status') ?></th></tr></thead>
<tbody>
<?php foreach ($this->items as $b) : ?>
<tr>
  <td><?= (int) $b->id ?></td>
  <td><?= HTMLHelper::_('date', $b->date_from, 'd.m.Y', false) ?> – <?= HTMLHelper::_('date', $b->date_to, 'd.m.Y', false) ?></td>
  <td><?= $this->escape("$b->name, $b->phone, $b->email") ?><br><small><?= $this->escape($b->note) ?></small></td>
  <td><?php foreach ($b->lines as $l) {
      echo (int) $l->qty . ' × ' . $this->escape($l->name) . '<br>';
  } ?></td>
  <td><?= $b->total ?></td>
  <td><select class="form-select" onchange="const f=this.form;f.bid.value=<?= (int) $b->id ?>;f.status.value=this.value;f.task.value='setStatus';f.submit()">
    <?php foreach (Rental::STATUS as $s) : ?><option value="<?= $s ?>" <?= $s === $b->status ? 'selected' : '' ?>><?= Text::_(Rental::statusKey($s)) ?></option><?php endforeach; ?>
  </select></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?= $this->pagination->getListFooter() ?>
<input type="hidden" name="task" value=""><input type="hidden" name="boxchecked" value="0">
<?= HTMLHelper::_('form.token') ?>
<input type="hidden" name="bid"><input type="hidden" name="status">
</form>
