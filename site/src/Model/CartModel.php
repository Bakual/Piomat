<?php
namespace Piomat\Component\Piomat\Site\Model;
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Mail\MailerFactoryInterface;
use Piomat\Component\Piomat\Administrator\Helper\Rental;
class CartModel extends FormModel
{
    public function getForm($data = [], $loadData = true)
    {
        return $this->loadForm('com_piomat.booking', 'booking', ['control' => 'jform', 'load_data' => $loadData]);
    }

    protected function loadFormData()
    {
        return Factory::getApplication()->getUserState('com_piomat.booking.data', []);
    }

    public function getCart(): array
    {
        return (array) Factory::getApplication()->getUserState('com_piomat.cart', []);
    }

    public function setQuantities(array $quantities): void
    {
        $cart = $this->getCart();
        foreach ($quantities as $id => $qty) {
            $cart[(int) $id] = max(0, (int) $qty);
        }
        Factory::getApplication()->setUserState('com_piomat.cart', array_filter($cart));
    }

    public function getCartItems(): array
    {
        $ids = array_keys($this->getCart());
        if (!$ids) {
            return [];
        }
        $db = $this->getDatabase();
        $query = $db->getQuery(true)->select('*')->from($db->quoteName('#__piomat_items'))
            ->where($db->quoteName('published') . ' = 1')->whereIn($db->quoteName('id'), $ids)
            ->order($db->quoteName(['category', 'name']));
        return $db->setQuery($query)->loadObjectList();
    }

    public function submit(array $data): int
    {
        $app = Factory::getApplication();
        $from = (string) $app->getUserState('com_piomat.from');
        $to = (string) $app->getUserState('com_piomat.to');
        if (!Rental::validPeriod($from, $to)) {
            throw new \RuntimeException(Text::_('COM_PIOMAT_NEED_PERIOD'));
        }
        $db = $this->getDatabase();
        // Sperre gegen gleichzeitige Doppelbuchungen
        if (!$db->setQuery($db->getQuery(true)->select("GET_LOCK('piomat', 10)"))->loadResult()) {
            throw new \RuntimeException(Text::_('COM_PIOMAT_TRY_AGAIN'));
        }
        try {
            $cart = $this->getCart();
            $booking = (object) ['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
                'note' => $data['note'] ?? '', 'date_from' => $from, 'date_to' => $to, 'status' => 'angefragt',
                'total' => 0, 'created' => Factory::getDate()->toSql()];
            $lines = [];
            $text = '';
            foreach ($this->getCartItems() as $item) {
                $qty = $cart[$item->id];
                if ($qty > Rental::available($item, $from, $to)) {
                    throw new \RuntimeException(Text::sprintf('COM_PIOMAT_NOT_AVAILABLE', $item->name));
                }
                $price = Rental::price($item, Rental::days($from, $to), $qty);
                $lines[] = (object) ['item_id' => $item->id, 'qty' => $qty, 'price' => $price];
                $booking->total += $price;
                $text .= "$qty x {$item->name}: CHF " . number_format($price, 2) . "\n";
            }
            if (!$lines) {
                throw new \RuntimeException(Text::_('COM_PIOMAT_CART_EMPTY'));
            }
            $db->transactionStart();
            try {
                $db->insertObject('#__piomat_bookings', $booking, 'id');
                foreach ($lines as $line) {
                    $line->booking_id = $booking->id;
                    $db->insertObject('#__piomat_bookings_items', $line);
                }
                $db->transactionCommit();
            } catch (\Throwable $e) {
                $db->transactionRollback();
                throw $e;
            }
        } finally {
            $db->setQuery($db->getQuery(true)->select("RELEASE_LOCK('piomat')"))->execute();
        }
        $app->setUserState('com_piomat.cart', []);
        $body = Text::sprintf('COM_PIOMAT_MAIL_SUBJECT', $booking->id) . "\n{$booking->name}, {$booking->phone}, {$booking->email}\n"
            . Text::_('COM_PIOMAT_PICKUP') . ": $from\n" . Text::_('COM_PIOMAT_RETURN') . ": $to\n\n" . $text
            . 'Total: CHF ' . number_format($booking->total, 2) . "\n" . Text::_('COM_PIOMAT_PAYMENT') . "\n\n{$booking->note}";
        foreach ([$booking->email, $app->get('mailfrom')] as $recipient) {
            try {
                $mail = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();
                $mail->addRecipient($recipient);
                $mail->setSubject(Text::sprintf('COM_PIOMAT_MAIL_SUBJECT', $booking->id));
                $mail->setBody($body);
                $mail->Send();
            } catch (\Throwable $e) {
                $app->enqueueMessage(Text::_('COM_PIOMAT_MAIL_FAILED'), 'warning');
            }
        }
        return (int) $booking->id;
    }
}
