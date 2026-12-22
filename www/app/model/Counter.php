<?php
namespace MyApp;
use MyApp\Database;

class Counter {
    public $id;
    public $user;
    public $name;
    public $value;
    public $visibility;

    public const OTHERS_ALL = 1;
    public const OTHERS_VIEW = 2;
    public const OTHERS_NONE = 3;

    function __construct($id, $user, $name, $value, $visibility) {
        $this->id = $id;
        $this->user = $user;
        $this->name = $name;
        $this->value = $value;
        $this->visibility = $visibility;
    } 

    public static function getById(int $id) {
        Database::instance()->storeQuery('SELECT * FROM counters WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $counter_data = $stmt->get_result()->fetch_assoc();

        if ($counter_data) {
            return new Counter(
                $counter_data['id'],
                $counter_data['user'],
                $counter_data['name'],
                $counter_data['value'],
                $counter_data['visibility']
            );
        }

        return NULL;

    }

    public static function createNew(int $user, string $name, int $visibility) {
        if ($name == "") {
            ErrorHandler::addError("Geen naam ingevuld");
            return NULL;
        }
        if (strlen($name) > 20) {
            ErrorHandler::addError("De naam is te lang");
            return NULL;
        }
        if ($visibility > 3 || $visibility < 1) {
             ErrorHandler::addError("Geen geldige zichtbaarheids stand");
            return NULL;
        }
        $counters = Counter::getCounters();
        foreach ($counters as $counter) {
            if ($counter->name == $name) {
                ErrorHandler::addError("Deze counter bestaat al");
                return NULL;
            }
        }
        Database::instance()->storeQuery("INSERT INTO `counters` (user, name, value, visibility) VALUES ('$user', '$name', 0, '$visibility')");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return Counter::getById($stmt->insert_id);
        }

        return null;
    }

    public static function getCounters(): array {
        Database::instance()->storeQuery('SELECT * FROM counters');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $counters = [];
        while ($counter_data = $result->fetch_assoc()) {
            $counters[$counter_data['id']] = new Counter(
                $counter_data['id'],
                $counter_data['user'],
                $counter_data['name'],
                $counter_data['value'],
                $counter_data['visibility']
            );
        }

        return $counters;
    }

    public static function incrementCounter(int $id, int $increment= 1) {
        Database::instance()->storeQuery('UPDATE counters SET value = value + ? WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param(
            'ii',
            $increment,
            $id
        );
        $stmt->execute();

        return Counter::getById($id);
    }

    public static function decrementCounter(int $id, int $decrement= 1) {
        Database::instance()->storeQuery('UPDATE counters SET value = value - ? WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param(
            'ii',
            $decrement,
            $id
        );
        $stmt->execute();

        return Counter::getById($id);
    }

    public static function deleteCounter(int $id) {
        Buzz::deleteBuzzesFromTeam($id);
        Database::instance()->storeQuery('DELETE FROM counters WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function deleteAllCounters() {
        Database::instance()->storeQuery('DELETE FROM counters');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
    }

    public static function clearCounterValues() {
        Database::instance()->storeQuery('UPDATE counters SET value = 0');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
    }

}
?>