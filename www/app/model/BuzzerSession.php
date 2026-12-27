<?php
namespace MyApp;
use MyApp\Database;

class BuzzerSession {
    public $id;

    public $user;

    public $name;

    public $username;

    function __construct($id, $user, $name, $username) {
        $this->id = $id;
        $this->user = $user;
        $this->name = $name;
        $this->username = $username;

    } 

    public static function getById(int $id) {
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

    public static function getBuzzerSessions() {
        Database::instance()->storeQuery('SELECT buzzer_sessions.*, users.username FROM `buzzer_sessions` LEFT JOIN users ON buzzer_sessions.user = users.id ORDER BY buzzer_sessions.name');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $sessions = [];
        while ($session_data = $result->fetch_assoc()) {
            $sessions[] = new BuzzerSession(
                $session_data['id'],
                $session_data['user'],
                $session_data['name'],
                $session_data['username']
            );
        }

        return $sessions;
    }

    public static function createNew(int $user, string $name) {
        if (strlen($name) == 0) {
            ErrorHandler::addError("Geen naam ingevuld");
            return NULL;
        }
        Database::instance()->storeQuery("INSERT INTO `buzzer_sessions` (user, name) VALUES ('$user', '$name')");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return BuzzerSession::getById($stmt->insert_id);
        }

        return null;
    }

    public static function deleteBuzzerSession(int $id) {
        Team::deleteTeamsBySession($id);
        Database::instance()->storeQuery('DELETE FROM buzzer_sessions WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function deleteAllBuzzerSessions() {
        Database::instance()->storeQuery('DELETE FROM buzzer_sessions');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
    }
}
?>