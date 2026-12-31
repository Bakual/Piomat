<?php
namespace Piomat\Component\Piomat\Site\Model;
defined('_JEXEC') or die;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
class CatalogModel extends ListModel
{
    protected function populateState($ordering = null, $direction = null)
    {
        parent::populateState($ordering, $direction);
        $input = Factory::getApplication()->getInput();
        $this->setState('list.start', $input->getUint('limitstart', $input->getUint('start', 0)));
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)->select('*')->from($db->quoteName('#__piomat_items'))
            ->where($db->quoteName('published') . ' = 1')->order($db->quoteName(['category', 'name']));
        if ($category = (string) $this->getState('filter.category')) {
            $query->where($db->quoteName('category') . ' = :category')->bind(':category', $category);
        }
        if ($search = trim((string) $this->getState('filter.search'))) {
            $like1 = $like2 = '%' . addcslashes($search, '%_\\') . '%';
            $query->where('(' . $db->quoteName('name') . ' LIKE :s1 OR ' . $db->quoteName('description') . ' LIKE :s2)')
                ->bind(':s1', $like1)->bind(':s2', $like2);
        }
        return $query;
    }
}
