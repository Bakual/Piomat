<?php
namespace Piomat\Component\Piomat\Administrator\Model;
defined('_JEXEC') or die;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\ListModel;
class BookingsModel extends ListModel
{
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        $config['filter_fields'] = ['a.id', 'a.name', 'a.date_from', 'a.total', 'a.status', 'status'];
        parent::__construct($config, $factory);
    }

    public function getItems()
    {
        $items = parent::getItems();
        foreach ($items ?: [] as $item) {
            $item->lines = Rental::lines((int) $item->id);
        }
        return $items;
    }

    protected function populateState($ordering = 'a.date_from', $direction = 'DESC')
    {
        parent::populateState($ordering, $direction);
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)->select('a.*')->from($db->quoteName('#__piomat_bookings', 'a'));
        $status = (string) $this->getState('filter.status');
        if ($status !== '') {
            $query->where($db->quoteName('a.status') . ' = :status')->bind(':status', $status);
        }
        if ($search = trim((string) $this->getState('filter.search'))) {
            $like1 = $like2 = '%' . addcslashes($search, '%_\\') . '%';
            $query->where('(' . $db->quoteName('a.name') . ' LIKE :s1 OR ' . $db->quoteName('a.email') . ' LIKE :s2)')
                ->bind(':s1', $like1)->bind(':s2', $like2);
        }
        return $query->order($db->escape($this->getState('list.ordering', 'a.date_from') . ' ' . $this->getState('list.direction', 'DESC')));
    }
}
