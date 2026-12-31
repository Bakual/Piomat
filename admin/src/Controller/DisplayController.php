<?php
namespace Piomat\Component\Piomat\Administrator\Controller;
defined('_JEXEC') or die;
use Joomla\CMS\Router\Route;
use Joomla\Database\ParameterType;
use Joomla\CMS\Language\Text;
use Joomla\Filesystem\Folder;
use Joomla\CMS\MVC\Controller\BaseController;
use Piomat\Component\Piomat\Administrator\Helper\Rental;

class DisplayController extends BaseController
{
    protected $default_view = 'items';

    private function back(string $msg, string $type = 'message', string $view = 'items')
    {
        return $this->setRedirect(Route::_('index.php?option=com_piomat&view=' . $view, false), $msg, $type);
    }

    private function allowed(string $action): bool
    {
        return $this->app->getIdentity()->authorise($action, 'com_piomat');
    }

    public function display($cachable = false, $urlparams = [])
    {
        $view = $this->input->get('view', 'items');
        if ($view === 'bookings' && !$this->allowed('piomat.bookings')) {
            return $this->back(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
        }
        $id = $this->input->getInt('id');
        if ($view === 'item' && !($id ? $this->checkEditId('com_piomat.edit.item', $id) : $this->allowed('core.create'))) {
            return $this->back(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
        }
        return parent::display($cachable, $urlparams);
    }

    public function renameCategory()
    {
        $this->checkToken();
        if (!$this->allowed('core.edit')) {
            return $this->back(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
        }
        $from = $this->input->post->getString('from', '');
        $to = trim($this->input->post->getString('to', ''));
        $db = Rental::db();
        $query = $db->getQuery(true)->update($db->quoteName('#__piomat_items'))
            ->set($db->quoteName('category') . ' = :to')->where($db->quoteName('category') . ' = :from')
            ->bind(':to', $to)->bind(':from', $from);
        $db->setQuery($query)->execute();
        return $this->back(Text::_('COM_PIOMAT_CATEGORY_RENAMED'));
    }

    public function import()
    {
        $this->checkToken();
        if (!$this->allowed('core.create')) {
            return $this->back(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
        }
        $db = Rental::db();
        if (!\in_array($db->getPrefix() . 'hikashop_product', $db->getTableList())) {
            return $this->back(Text::_('COM_PIOMAT_NO_HIKASHOP'), 'warning');
        }
        $query = fn (string $column, string $table) => $db->getQuery(true)->select($column)->from($db->quoteName($table));
        $done = $db->setQuery($query('hikashop_id', '#__piomat_items')->where('hikashop_id > 0'))->loadColumn();
        $q = $query('config_value', '#__hikashop_config')->where("config_namekey = 'uploadfolder'");
        $folder = trim($db->setQuery($q)->loadResult() ?: 'images/com_hikashop/upload', '/') . '/';
        Folder::create(JPATH_ROOT . '/images/piomat');
        $count = $unlimited = $noImage = 0;
        $q = $query('*', '#__hikashop_product')->where("product_type = 'main'");
        foreach ($db->setQuery($q)->loadObjectList() as $p) {
            $id = (int) $p->product_id;
            if (\in_array($id, $done)) {
                continue;
            }
            $q = $query('product_quantity', '#__hikashop_product')->where('product_parent_id = :id')->bind(':id', $id, ParameterType::INTEGER);
            $variants = $db->setQuery($q)->loadColumn();
            $stock = (int) $p->product_quantity;
            if ($variants) {
                $stock = min($variants) < 0 ? -1 : array_sum($variants);
            }
            $unlimited += $stock < 0 ? 1 : 0;
            $q = $query('MIN(price_value)', '#__hikashop_price')->where('price_product_id = :id')->where('price_min_quantity <= 1')
                ->bind(':id', $id, ParameterType::INTEGER);
            $price = $db->setQuery($q)->loadResult();
            $q = $db->getQuery(true)->select('c.category_name')->from($db->quoteName('#__hikashop_product_category', 'pc'))
                ->join('INNER', $db->quoteName('#__hikashop_category', 'c'), 'c.category_id = pc.category_id')
                ->where("c.category_type = 'product'")->where('pc.product_id = :id')->bind(':id', $id, ParameterType::INTEGER);
            $category = $db->setQuery($q, 0, 1)->loadResult();
            $q = $query('file_path', '#__hikashop_file')->where("file_type = 'product'")->where('file_ref_id = :id')
                ->order('file_ordering')->bind(':id', $id, ParameterType::INTEGER);
            $source = $db->setQuery($q, 0, 1)->loadResult();
            $image = '';
            if ($source) {
                $from = JPATH_ROOT . '/' . $folder . $source;
                $target = 'images/piomat/' . $id . '-' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($source));
                if (preg_match('/\.(jpe?g|png|webp|gif)$/i', $source) && is_file($from) && copy($from, JPATH_ROOT . '/' . $target)) {
                    $image = $target;
                } else {
                    $noImage++;
                }
            }
            $item = (object) [
                'name' => html_entity_decode($p->product_name, ENT_QUOTES, 'UTF-8'),
                'description' => trim(html_entity_decode(strip_tags((string) $p->product_description), ENT_QUOTES, 'UTF-8')),
                'stock' => max(0, $stock), 'price' => (float) $price, 'published' => (int) $p->product_published,
                'category' => html_entity_decode((string) $category, ENT_QUOTES, 'UTF-8'), 'image' => $image, 'hikashop_id' => $id,
            ];
            $db->insertObject('#__piomat_items', $item);
            $count++;
        }
        return $this->back(Text::sprintf('COM_PIOMAT_IMPORT_DONE', $count, $unlimited, $noImage));
    }

    public function setStatus()
    {
        $this->checkToken();
        if (!$this->allowed('piomat.bookings')) {
            return $this->back(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
        }
        $id = $this->input->post->getInt('bid');
        $status = $this->input->post->getString('status');
        $db = Rental::db();
        $query = $db->getQuery(true)->select('*')->from($db->quoteName('#__piomat_bookings'))
            ->where($db->quoteName('id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
        $b = $db->setQuery($query)->loadObject();
        if (!$b || !\in_array($status, Rental::STATUS, true)) {
            return $this->back(Text::_('COM_PIOMAT_INVALID'), 'warning', 'bookings');
        }
        // Reaktivieren nur, wenn das Material noch frei ist
        if (!\in_array($b->status, Rental::BLOCKING) && \in_array($status, Rental::BLOCKING)) {
            foreach (Rental::lines($id) as $line) {
                $itemId = (int) $line->item_id;
                $query = $db->getQuery(true)->select('*')->from($db->quoteName('#__piomat_items'))
                    ->where($db->quoteName('id') . ' = :id')->bind(':id', $itemId, ParameterType::INTEGER);
                if ($line->qty > Rental::available($db->setQuery($query)->loadObject(), $b->date_from, $b->date_to)) {
                    return $this->back(Text::_('COM_PIOMAT_ALREADY_BOOKED'), 'warning', 'bookings');
                }
            }
        }
        $update = (object) ['id' => $id, 'status' => $status];
        $db->updateObject('#__piomat_bookings', $update, 'id');
        return $this->back(Text::_('COM_PIOMAT_STATUS_CHANGED'), 'message', 'bookings');
    }
}
