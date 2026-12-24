<?php
namespace MyApp;
use MyApp\Database;

class MazeData {
    public int $id;

    public int $user;

    public int $highscore;

    public int $completions;

    public int $biggest;

    public string $username;

    function __construct(int $id, int $user, int $highscore, int $completions, int $biggest, string $username) {
        $this->id = $id;
        $this->user = $user;
        $this->highscore = $highscore;
        $this->completions = $completions;
        $this->biggest = $biggest;
        $this->username = $username;
    } 

    public static function createNew(int $user, $highscore = 0, $completions = 0, $biggest = 0) {
        Database::instance()->storeQuery("INSERT INTO `maze_data` (user, highscore, completions, biggest) VALUES ($user, $highscore, $completions, $biggest)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return MazeData::getById($stmt->insert_id);
        }

        return null;
    }

    public static function getById(int $id) {
        Database::instance()->storeQuery('SELECT maze_data.*, users.username FROM maze_data LEFT JOIN users ON maze_data.user = users.id WHERE maze_data.id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $maze_data = $stmt->get_result()->fetch_assoc();

        if ($maze_data) {
            return new MazeData(
                $maze_data['id'],
                $maze_data['user'],
                $maze_data['highscore'],
                $maze_data['completions'],
                $maze_data['biggest'],
                $maze_data['username']
            );
        }

        return NULL;

    }

    public static function getByUserId(int $user_id) {
        Database::instance()->storeQuery('SELECT maze_data.*, users.username FROM maze_data LEFT JOIN users ON maze_data.user = users.id WHERE maze_data.user = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $maze_data = $stmt->get_result()->fetch_assoc();

        if ($maze_data) {
            return new MazeData(
                $maze_data['id'],
                $maze_data['user'],
                $maze_data['highscore'],
                $maze_data['completions'],
                $maze_data['biggest'],
                $maze_data['username']
            );
        }

        return NULL;

    }

    public static function getMazeData(string $order): array {
        Database::instance()->storeQuery("SELECT maze_data.*, users.username FROM maze_data LEFT JOIN users ON maze_data.user = users.id ORDER BY `$order` DESC");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $maze_datas = [];
        while ($maze_data = $result->fetch_assoc()) {
            array_push($maze_datas, new MazeData(
                $maze_data['id'],
                $maze_data['user'],
                $maze_data['highscore'],
                $maze_data['completions'],
                $maze_data['biggest'],
                $maze_data['username']
            ));
        }

        return $maze_datas;
    }

    public static function finishedGame(int $user_id, int $score, int $size) {
        $maze_data = MazeData::getByUserId($user_id);
        if ($maze_data == NULL) {
            //create new maze data
            $data = MazeData::createNew($user_id, $score, 1, $size);
            if ($data == NULL) {
                ErrorHandler::addError("kon de nieuwe score niet updaten");
            }
        } else {
            //update maze data
            $new_score = $maze_data->highscore;
            if ($score > $new_score) {
                $new_score = $score;
            }
            $new_size = $maze_data->biggest;
            if ($size > $new_size) {
                $new_size = $size;
            }
            Database::instance()->storeQuery('UPDATE maze_data SET highscore = ?, biggest = ?, completions = completions + 1 WHERE id = ?');
            $stmt = Database::instance()->prepareStoredQuery();
            $stmt->bind_param('iii',
                $new_score,
                $new_size,
                $maze_data->id);
            $stmt->execute();
        }
    }

    public static function deleteMazeData(int $id) {
        Database::instance()->storeQuery('DELETE FROM maze_data WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function deleteAllMaze_Data() {
        Database::instance()->storeQuery('DELETE FROM maze_data');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
    }

}
?>