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
<form action="<?= Route::_('index.php?option=com_piomat&view=items') ?>" method="post" name="adminForm" id="adminForm">
<?= LayoutHelper::render('joomla.searchtools.default', ['view' => $this]) ?>
<table class="table table-striped">
<thead><tr><td class="w-1"><?= HTMLHelper::_('grid.checkall') ?></td><th><?= $sort('JSTATUS', 'a.published') ?></th><th></th><th><?= $sort(Text::_('COM_PIOMAT_NAME'), 'a.name') ?></th><th><?= $sort(Text::_('COM_PIOMAT_CATEGORY'), 'a.category') ?></th><th><?= $sort(Text::_('COM_PIOMAT_STOCK'), 'a.stock') ?></th><th><?= $sort(Text::_('COM_PIOMAT_PRICE_DAY_SHORT'), 'a.price') ?></th><th><?= $sort('ID', 'a.id') ?></th></tr></thead>
<tbody>
<?php foreach ($this->items as $i => $item) : ?>
<tr class="row<?= $i % 2 ?>">
  <td><?= HTMLHelper::_('grid.id', $i, $item->id) ?></td>
  <td><?= HTMLHelper::_('jgrid.published', $item->published, $i, 'items.') ?></td>
  <td><?php if ($item->image) : ?><img src="<?= \Joomla\CMS\Uri\Uri::root() . $this->escape($item->image) ?>" alt="" loading="lazy" style="width:48px"><?php endif; ?></td>
  <th><a href="<?= Route::_('index.php?option=com_piomat&task=item.edit&id=' . (int) $item->id) ?>"><?= $this->escape($item->name) ?></a></th>
  <td><?= $this->escape($item->category) ?></td><td><?= (int) $item->stock ?></td><td><?= $item->price ?></td><td><?= (int) $item->id ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?= $this->pagination->getListFooter() ?>
<input type="hidden" name="task" value=""><input type="hidden" name="boxchecked" value="0">
<?= HTMLHelper::_('form.token') ?>
<?php $cats = Rental::categories(); ?>
<?php if (\Joomla\CMS\Factory::getApplication()->getIdentity()->authorise('core.edit', 'com_piomat')) : ?>
<details><summary><?= Text::_('COM_PIOMAT_RENAME_CATEGORY') ?></summary><div class="d-flex gap-2 mt-2">
  <select name="from" class="form-select w-auto"><?php foreach ($cats as $cat) : ?><option><?= $this->escape($cat) ?></option><?php endforeach; ?></select>
  <input name="to" class="form-control w-auto" placeholder="<?= Text::_('COM_PIOMAT_NEW_NAME') ?>">
  <button type="button" class="btn btn-secondary" onclick="this.form.task.value='renameCategory';this.form.submit()"><?= Text::_('COM_PIOMAT_RENAME') ?></button>
</div></details>
<?php endif; ?>
</form>
