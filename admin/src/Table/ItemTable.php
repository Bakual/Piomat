<?php
namespace Piomat\Component\Piomat\Administrator\Table;
defined('_JEXEC') or die;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;
class ItemTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__piomat_items', 'id', $db);
    }

    public function check()
    {
        $this->name = trim($this->name);
        $this->image = (string) strtok((string) $this->image, '#');
        return $this->name !== '';
    }
}
