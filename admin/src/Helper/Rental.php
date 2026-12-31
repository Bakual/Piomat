<?php
namespace Piomat\Component\Piomat\Administrator\Helper;
defined('_JEXEC') or die;
use Joomla\Database\ParameterType;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class Rental
{
    public const STATUS = ['angefragt', 'bestätigt', 'abgeholt', 'zurück', 'storniert'];
    public const BLOCKING = ['angefragt', 'bestätigt', 'abgeholt'];

    public static function statusKey(string $status): string
    {
        return 'COM_PIOMAT_STATUS_' . array_search($status, self::STATUS);
    }

    public static function db(): DatabaseInterface
    {
        return Factory::getContainer()->get(DatabaseInterface::class);
    }

    public static function lines(int $bookingId): array
    {
        $db = self::db();
        $query = $db->getQuery(true)->select($db->quoteName(['l.item_id', 'l.qty', 'i.name']))
            ->from($db->quoteName('#__piomat_bookings_items', 'l'))
            ->join('INNER', $db->quoteName('#__piomat_items', 'i'), $db->quoteName('i.id') . ' = ' . $db->quoteName('l.item_id'))
            ->where($db->quoteName('l.booking_id') . ' = :id')->bind(':id', $bookingId, ParameterType::INTEGER);
        return $db->setQuery($query)->loadObjectList();
    }

    public static function categories(): array
    {
        $db = self::db();
        $query = $db->getQuery(true)->select('DISTINCT ' . $db->quoteName('category'))->from($db->quoteName('#__piomat_items'))
            ->where($db->quoteName('category') . " <> ''")->order($db->quoteName('category'));
        return $db->setQuery($query)->loadColumn();
    }

    public static function date(string $s): ?\DateTimeImmutable
    {
        $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $s);
        return $d && $d->format('Y-m-d') === $s ? $d : null;
    }

    public static function validPeriod(string $from, string $to): bool
    {
        return self::date($from) && self::date($to) && $from >= date('Y-m-d') && $to >= $from && self::days($from, $to) <= 60;
    }

    /** Abhol- und Rückgabetag zählen beide. */
    public static function days(string $from, string $to): int
    {
        return self::date($from)->diff(self::date($to))->days + 1;
    }

    public static function discounts(): string
    {
        return (string) ComponentHelper::getParams('com_piomat')->get('discounts', '3:10,7:20,14:30');
    }

    /** Globale Staffel "3:10,7:20" = ab 3 Tagen 10 %, ab 7 Tagen 20 % */
    public static function price(object $item, int $days, int $qty = 1): float
    {
        $percent = 0;
        foreach (explode(',', self::discounts()) as $tier) {
            [$min, $p] = array_pad(explode(':', $tier), 2, 0);
            if ((int) $min > 0 && $days >= (int) $min) {
                $percent = max($percent, min(100, (float) $p));
            }
        }
        // auf 5 Rappen runden
        return round($item->price * $days * $qty * (1 - $percent / 100) * 20) / 20;
    }

    /** Freie Stückzahl = Bestand minus höchste Tagesbelegung im Zeitraum */
    public static function available(object $item, string $from, string $to): int
    {
        $db = self::db();
        $id = (int) $item->id;
        $query = $db->getQuery(true)->select($db->quoteName(['l.qty', 'b.date_from', 'b.date_to']))
            ->from($db->quoteName('#__piomat_bookings_items', 'l'))
            ->join('INNER', $db->quoteName('#__piomat_bookings', 'b'), $db->quoteName('b.id') . ' = ' . $db->quoteName('l.booking_id'))
            ->where($db->quoteName('l.item_id') . ' = :item')
            ->whereIn($db->quoteName('b.status'), self::BLOCKING, ParameterType::STRING)
            ->where($db->quoteName('b.date_from') . ' <= :to')->where($db->quoteName('b.date_to') . ' >= :from')
            ->bind(':item', $id, ParameterType::INTEGER)->bind(':to', $to)->bind(':from', $from);
        $lines = $db->setQuery($query)->loadObjectList();
        $peak = 0;
        for ($d = self::date($from); $d <= self::date($to); $d = $d->modify('+1 day')) {
            $day = $d->format('Y-m-d');
            $used = 0;
            foreach ($lines as $l) {
                if ($l->date_from <= $day && $l->date_to >= $day) {
                    $used += $l->qty;
                }
            }
            $peak = max($peak, $used);
        }
        return max(0, $item->stock - $peak);
    }
}
