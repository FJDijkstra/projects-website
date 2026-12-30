<?php
namespace MyApp;
use MyApp\Database;

//Class representing a buzzer session which teams can be added to
class BuzzerSession {
    //id of the buzzer session
    public int $id;

    //id of the user that owns the session and has admin access to this session
    public int $user;

    //name of the session
    public string $name;

    //name of the user that owns the session
    public string $username;

    //construct new BuzzerSession
    function __construct(int $id, int $user, string $name, string $username) {
        $this->id = $id;
        $this->user = $user;
        $this->name = $name;
        $this->username = $username;

    } 

    //create a new BuzzerSession
    public static function createNew(int $user, string $name): BuzzerSession|NULL {
        if (strlen($name) == 0) {
            ErrorHandler::addError("geen naam ingevuld");
            return NULL;
        }
        Database::instance()->storeQuery("INSERT INTO `buzzer_sessions` (user, name) VALUES ('$user', '$name')");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return BuzzerSession::getById($stmt->insert_id);
        }

        return NULL;
    }

    //get BuzzerSession from database based on id
    public static function getById(int $id): BuzzerSession|NULL {
        Database::instance()->storeQuery('SELECT buzzer_sessions.*, users.username FROM `buzzer_sessions` LEFT JOIN users ON buzzer_sessions.user = users.id WHERE buzzer_sessions.id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $session_data = $stmt->get_result()->fetch_assoc();

        if ($session_data) {
            return new BuzzerSession(
                $session_data['id'],
                $session_data['user'],
                $session_data['name'],
                $session_data['username']
            );
        }

        return NULL;
    }

    //get all buzzer sessions from the database
    public static function getBuzzerSessions(): array {
        Database::instance()->storeQuery('SELECT buzzer_sessions.*, users.username FROM `buzzer_sessions` LEFT JOIN users ON buzzer_sessions.user = users.id ORDER BY buzzer_sessions.name');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $sessions = [];
        while ($session_data = $result->fetch_assoc()) {
            array_push($sessions, new BuzzerSession(
                $session_data['id'],
                $session_data['user'],
                $session_data['name'],
                $session_data['username']
            ));
        }

        return $sessions;
    }

    //deletes a BuzzerSession from the database based on id
    public static function deleteBuzzerSession(int $id): void {
        Team::deleteTeamsBySession($id);
        Database::instance()->storeQuery('DELETE FROM buzzer_sessions WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("verwijderen van de sessie is mislukt");
        }
    }

    //deletes all BuzzerSessions from the database
    public static function deleteAllBuzzerSessions(): void {
        Database::instance()->storeQuery('DELETE FROM buzzer_sessions');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("verwijderen van alle sessies is mislukt");
        }
    }
}
?>