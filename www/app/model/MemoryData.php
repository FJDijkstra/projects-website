<?php
namespace MyApp;

use Error;
use MyApp\Database;

//class representing all statistics tracked for the memory minigame
class MemoryData {
    //the id of the memory data
    public int $id;

    //user to whom the statistics belong to
    public int $user;

    //the least amount of turns used to complete
    public int $highscore;

    //the amount of memory games completed
    public int $completions;

    //username of the user
    public string $username;

    //construct a MemoryData
    function __construct(int $id, int $user, int $highscore, int $completions, string $username) {
        $this->id = $id;
        $this->user = $user;
        $this->highscore = $highscore;
        $this->completions = $completions;
        $this->username = $username;
    } 

    //create a new MemoryData
    public static function createNew(int $user, $highscore = 0, $completions = 0): MemoryData|NULL {
        Database::instance()->storeQuery("INSERT INTO `memory_data` (user, highscore, completions) VALUES (?, ?, ?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('iii', $user, $highscore, $completions);
        $stmt->execute();
        if ($stmt->insert_id) {
            return MemoryData::getById($stmt->insert_id);
        }
        
        return null;
    }

    //gets MemoryData from the datbase based on id
    public static function getById(int $id): MemoryData|NULL {
        Database::instance()->storeQuery('SELECT memory_data.*, users.username FROM memory_data LEFT JOIN users ON memory_data.user = users.id WHERE memory_data.id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $memory_data = $stmt->get_result()->fetch_assoc();

        if ($memory_data) {
            return new MemoryData(
                $memory_data['id'],
                $memory_data['user'],
                $memory_data['highscore'],
                $memory_data['completions'],
                $memory_data['username']
            );
        }

        return NULL;
    }

    //gets MemoryData from the database based on the user
    public static function getByUserId(int $user_id): MemoryData|NULL {
        Database::instance()->storeQuery('SELECT memory_data.*, users.username FROM memory_data LEFT JOIN users ON memory_data.user = users.id WHERE memory_data.user = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $memory_data = $stmt->get_result()->fetch_assoc();

        if ($memory_data) {
            return new MemoryData(
                $memory_data['id'],
                $memory_data['user'],
                $memory_data['highscore'],
                $memory_data['completions'],
                $memory_data['username']
            );
        }

        return NULL;
    }

    //gets all MemoryData from the datbase
    public static function getMemoryData(string $order): array {
        if (!in_array($order, ['highscore', 'completions'])){
            ErrorHandler::addError('kan niet sorteren op deze waarde');
            return [];
        }
        if ($order == 'highscore') {
            Database::instance()->storeQuery("SELECT memory_data.*, users.username FROM memory_data LEFT JOIN users ON memory_data.user = users.id ORDER BY `$order`");
        } else {
            Database::instance()->storeQuery("SELECT memory_data.*, users.username FROM memory_data LEFT JOIN users ON memory_data.user = users.id ORDER BY `$order` DESC");
        }
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $memory_datas = [];
        while ($memory_data = $result->fetch_assoc()) {
            array_push($memory_datas, new MemoryData(
                $memory_data['id'],
                $memory_data['user'],
                $memory_data['highscore'],
                $memory_data['completions'],
                $memory_data['username']
            ));
        }

        return $memory_datas;
    }

    //update statistics based on a finished game
    public static function finishedGame(int $user_id, int $score): MemoryData|NULL {
        $memory_data = MemoryData::getByUserId($user_id);
        if ($memory_data == NULL) {
            //create new memory data
            MemoryData::createNew($user_id, $score, 1);
        } else {
            //update memory data
            $new_score = $memory_data->highscore;
            if ($score < $new_score) {
                $new_score = $score;
            }
            Database::instance()->storeQuery('UPDATE memory_data SET highscore = ?, completions = completions + 1 WHERE id = ?');
            $stmt = Database::instance()->prepareStoredQuery();
            $stmt->bind_param('ii',
                $new_score,
                $memory_data->id);
            $stmt->execute();

            if ($stmt->errno > 0) {
                ErrorHandler::addError("kon de memory statistieken niet updaten");
                return NULL;
            }
        }
        return MemoryData::getByUserId($user_id);
    }

    //deleted MemoryData from the database based on id
    public static function deleteMemoryDataById(int $id): void {
        Database::instance()->storeQuery('DELETE FROM memory_data WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de memory statistieken niet verwijderen");
        }
    }

    //deletes all MemoryData from the database
    public static function deleteAllMemoryData(): void {
        Database::instance()->storeQuery('DELETE FROM memory_data');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de memory statistieken niet verwijderen");
        }
    }

}
?>