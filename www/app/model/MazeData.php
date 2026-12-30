<?php
namespace MyApp;
use MyApp\Database;

//Class representing all statistics tracked for the maze minigame
class MazeData {
    //id of the mazedata
    public int $id;

    //the user to whom the statistics belong
    public int $user;

    //highest score achieved
    public int $highscore;

    //number of mazes completed
    public int $completions;

    //biggest maze completed height x width
    public int $biggest;

    //username of the user
    public string $username;

    //construct a MazeData
    function __construct(int $id, int $user, int $highscore, int $completions, int $biggest, string $username) {
        $this->id = $id;
        $this->user = $user;
        $this->highscore = $highscore;
        $this->completions = $completions;
        $this->biggest = $biggest;
        $this->username = $username;
    } 

    //create a new MazeData
    public static function createNew(int $user, $highscore = 0, $completions = 0, $biggest = 0): MazeData|NULL {
        Database::instance()->storeQuery("INSERT INTO `maze_data` (user, highscore, completions, biggest) VALUES (?, ?, ?, ?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('iiii', $user, $highscore, $completions, $biggest);
        $stmt->execute();
        if ($stmt->insert_id) {
            return MazeData::getById($stmt->insert_id);
        }

        return null;
    }

    //get MazeData from the database based on id
    public static function getById(int $id): MazeData|NULL {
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

    //get MazeData from the database based on the user
    public static function getByUserId(int $user_id): MazeData|NULL {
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

    //gets all MazeData from the database
    public static function getMazeData(string $order): array {
        if (!in_array($order, ['highscore', 'completions', 'biggest'])){
            ErrorHandler::addError('kan niet sorteren op deze waarde');
            return [];
        }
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

    //update the statistics for a user based on the results of a game
    public static function finishedGame(int $user_id, int $score, int $size): MazeData|NULL {
        $maze_data = MazeData::getByUserId($user_id);
        if ($maze_data == NULL) {
            //create new maze data
            MazeData::createNew($user_id, $score, 1, $size);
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

            if ($stmt->errno > 0) {
                ErrorHandler::addError("kon statistieken niet updaten");
                return NULL;
            }
        }
        return MazeData::getByUserId($user_id);
    }

    //delete MazeData from the database based on id
    public static function deleteMazeDataById(int $id): void {
        Database::instance()->storeQuery('DELETE FROM maze_data WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de statistieken niet verwijderen");
        }
    }

    //delete all MazeData from the database
    public static function deleteAllMazeData(): void {
        Database::instance()->storeQuery('DELETE FROM maze_data');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon de statistieken niet verwijderen");
        }
    }
}
?>