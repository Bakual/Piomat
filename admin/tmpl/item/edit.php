<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
Factory::getApplication()->getDocument()->getWebAssetManager()->useScript('keepalive')->useScript('form.validate');
$cats = Rental::categories();
?>
<form action="<?= Route::_('index.php?option=com_piomat&layout=edit&id=' . (int) $this->item->id) ?>" method="post" name="adminForm" id="item-form" class="form-validate">
  <div class="card"><div class="card-body"><?= $this->form->renderFieldset('main') ?></div></div>
  <datalist id="cats"><?php foreach ($cats as $cat) : ?><option value="<?= $this->escape($cat) ?>"><?php endforeach; ?></datalist>
  <script>document.getElementById('jform_category').setAttribute('list', 'cats');</script>
  <input type="hidden" name="task" value="">
  <?= HTMLHelper::_('form.token') ?>
</form>
