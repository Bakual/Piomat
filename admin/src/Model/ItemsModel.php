<?php
namespace Piomat\Component\Piomat\Administrator\Model;
defined('_JEXEC') or die;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\ListModel;
class ItemsModel extends ListModel
{
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        $config['filter_fields'] = ['a.id', 'a.name', 'a.category', 'a.stock', 'a.price', 'a.published', 'category', 'published'];
        parent::__construct($config, $factory);
    }

    protected function populateState($ordering = 'a.name', $direction = 'ASC')
    {
        parent::populateState($ordering, $direction);
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)->select('a.*')->from($db->quoteName('#__piomat_items', 'a'));
        $category = (string) $this->getState('filter.category');
        if ($category !== '') {
            $query->where($db->quoteName('a.category') . ' = :category')->bind(':category', $category);
        }
        $published = (string) $this->getState('filter.published');
        if ($published !== '') {
            $query->where($db->quoteName('a.published') . ' = :published')->bind(':published', $published);
        }
        if ($search = trim((string) $this->getState('filter.search'))) {
            $like1 = $like2 = '%' . addcslashes($search, '%_\\') . '%';
            $query->where('(' . $db->quoteName('a.name') . ' LIKE :s1 OR ' . $db->quoteName('a.description') . ' LIKE :s2)')
                ->bind(':s1', $like1)->bind(':s2', $like2);
        }
        return $query->order($db->escape($this->getState('list.ordering', 'a.name') . ' ' . $this->getState('list.direction', 'ASC')));
    }
}
