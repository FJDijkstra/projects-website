<?php
namespace MyApp;
use MyApp\Database;

class MemoryData {
    public int $id;

    public int $user;

    public int $highscore;

    public int $completions;

    public string $username;

    function __construct(int $id, int $user, int $highscore, int $completions, string $username) {
        $this->id = $id;
        $this->user = $user;
        $this->highscore = $highscore;
        $this->completions = $completions;
        $this->username = $username;
    } 

    public static function createNew(int $user, $highscore = 0, $completions = 0) {
        Database::instance()->storeQuery("INSERT INTO `memory_data` (user, highscore, completions) VALUES ($user, $highscore, $completions)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return MemoryData::getById($stmt->insert_id);
        }

        return null;
    }

    public static function getById(int $id) {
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

    public static function getByUserId(int $user_id) {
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

    public static function getMemoryData(string $order): array {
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

    public static function finishedGame(int $user_id, int $score) {
        $memory_data = MemoryData::getByUserId($user_id);
        if ($memory_data == NULL) {
            //create new memory data
            $data = MemoryData::createNew($user_id, $score, 1);
            if ($data == NULL) {
                ErrorHandler::addError("kon de nieuwe score niet updaten");
            }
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
        }
    }

    public static function deleteMemoryData(int $id) {
        Database::instance()->storeQuery('DELETE FROM memory_data WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function deleteAllMemory_Data() {
        Database::instance()->storeQuery('DELETE FROM memory_data');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
    }

}
?>