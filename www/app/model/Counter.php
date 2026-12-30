<?php
namespace MyApp;

use Error;
use MyApp\Database;

//Class representing a Counter, it has a name, value and visibility state
class Counter {
    //id of the counter
    public int $id;

    //user that owns the counter
    public int $user;

    //name of the counter
    public string $name;

    //value of the counter
    public int $value;

    //visibility state of the counter, which can be on of the states below
    public int $visibility;

    //visibility states
    // Everyone can view and edit the counter
    public const OTHERS_ALL = 1;
    // Everyone can view the counter, but the owner can edit the counter
    public const OTHERS_VIEW = 2;
    // Only the owner can view and edit the counter
    public const OTHERS_NONE = 3;

    //construct a Counter
    function __construct(int $id, int $user, string $name, int $value, int $visibility) {
        $this->id = $id;
        $this->user = $user;
        $this->name = $name;
        $this->value = $value;
        $this->visibility = $visibility;
    }

    //create a new Counter
    public static function createNew(int $user, string $name, int $visibility) {
        if ($name == "") {
            ErrorHandler::addError("geen naam ingevuld");
            return NULL;
        }
        if (strlen($name) > 20) {
            ErrorHandler::addError("de naam is te lang");
            return NULL;
        }
        if ($visibility > 3 || $visibility < 1) {
             ErrorHandler::addError("geen geldige zichtbaarheids stand");
            return NULL;
        }
        $counters = Counter::getCounters();
        foreach ($counters as $counter) {
            if ($counter->name == $name) {
                ErrorHandler::addError("deze counter bestaat al");
                return NULL;
            }
        }
        Database::instance()->storeQuery("INSERT INTO `counters` (user, name, value, visibility) VALUES (?, ?, 0, ?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('isi', $user, $name, $visibility);
        $stmt->execute();
        if ($stmt->insert_id) {
            return Counter::getById($stmt->insert_id);
        }

        return null;
    }

    //gets a Counter from the database based on the id
    public static function getById(int $id): Counter|NULL {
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

    //get all Counters from the database
    public static function getCounters(): array {
        Database::instance()->storeQuery('SELECT * FROM counters');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $counters = [];
        while ($counter_data = $result->fetch_assoc()) {
            array_push($counters, new Counter(
                $counter_data['id'],
                $counter_data['user'],
                $counter_data['name'],
                $counter_data['value'],
                $counter_data['visibility']
            ));
        }

        return $counters;
    }

    //increment the Counter with a certain amount
    public function incrementCounter(int $increment= 1): Counter|NULL {
        Database::instance()->storeQuery('UPDATE counters SET value = value + ? WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param(
            'ii',
            $increment,
            $this->id
        );
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de counter niet verhogen");
            return NULL;
        }

        return Counter::getById($this->id);
    }

    //decrement the counter with a certain amount
    public function decrementCounter(int $decrement= 1): Counter|NULL {
        Database::instance()->storeQuery('UPDATE counters SET value = value - ? WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param(
            'ii',
            $decrement,
            $this->id
        );
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de counter niet verlagen");
            return NULL;
        }

        return Counter::getById($this->id);
    }

    //delete a Counter from the database based on id
    public static function deleteCounter(int $id): void {
        Buzz::deleteBuzzesFromTeam($id);
        Database::instance()->storeQuery('DELETE FROM counters WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de counter niet verwijderen");
        }
    }

    //delete all Counters from the database
    public static function deleteAllCounters(): void {
        Database::instance()->storeQuery('DELETE FROM counters');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de counters niet verwijderen");
        }
    }
}
?>