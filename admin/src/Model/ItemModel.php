<?php
namespace Piomat\Component\Piomat\Administrator\Model;
defined('_JEXEC') or die;
use Joomla\Database\ParameterType;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;
class ItemModel extends AdminModel
{
    public function getForm($data = [], $loadData = true)
    {
        return $this->loadForm('com_piomat.item', 'item', ['control' => 'jform', 'load_data' => $loadData]);
    }

    protected function loadFormData()
    {
        return Factory::getApplication()->getUserState('com_piomat.edit.item.data') ?: $this->getItem();
    }

    // Gebuchte Gegenstände nicht löschen, sondern deaktivieren
    protected function canDelete($record)
    {
        $db = $this->getDatabase();
        $id = (int) $record->id;
        $query = $db->getQuery(true)->select('COUNT(*)')->from($db->quoteName('#__piomat_bookings_items'))
            ->where($db->quoteName('item_id') . ' = :id')->bind(':id', $id, ParameterType::INTEGER);
        $used = $db->setQuery($query)->loadResult();
        return !$used && parent::canDelete($record);
    }
}
