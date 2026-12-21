<?php
namespace MyApp;
use MyApp\Database;

class Feedback {
    public $id;

    public $userid;
    public $feedback;
    public $timestamp;

    public $username;

    function __construct($id, $userid, $feedback, $timestamp, $username = null) {
        $this->id = $id;
        $this->userid = $userid;
        $this->feedback = $feedback;
        $this->timestamp = $timestamp;
        $this->username = $username;
    } 

    public static function getById(int $id) {
        Database::instance()->storeQuery('SELECT feedback.*, users.username FROM feedback LEFT JOIN users ON feedback.user = users.id WHERE feedback.id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $feedback_data = $stmt->get_result()->fetch_assoc();

        if ($feedback_data) {
            return new Feedback(
                $feedback_data['id'],
                $feedback_data['user'],
                $feedback_data['feedback'],
                $feedback_data['timestamp'],
                $feedback_data['username']
            );
        }

        return NULL;

    }

    public static function createNew(string $feedback, int $userid) {
        if ($feedback == "") {
            ErrorHandler::addError("Geen feedback ingevuld");
            return NULL;
        }
        if (strlen($feedback) > 200) {
            ErrorHandler::addError("Feedback is te lang");
            return NULL;
        }
        Database::instance()->storeQuery("INSERT INTO `feedback` (feedback, user) VALUES ('$feedback', $userid)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return Feedback::getById($stmt->insert_id);
        }

        return null;
    }

    public static function getFeedback(): array {
        Database::instance()->storeQuery('SELECT feedback.*, users.username FROM feedback LEFT JOIN users ON feedback.user = users.id');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $feedback = [];
        while ($feedback_data = $result->fetch_assoc()) {
            $feedback[$feedback_data['id']] = new Feedback(
                $feedback_data['id'],
                $feedback_data['user'],
                $feedback_data['feedback'],
                $feedback_data['timestamp'],
                $feedback_data['username']
            );
        }

        return $feedback;

    }

    public static function getFeedbackByUserId(int $userid): array {
        Database::instance()->storeQuery('SELECT feedback.*, users.username FROM feedback LEFT JOIN users ON feedback.user = users.id WHERE feedback.user = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $userid);
        $stmt->execute();
        $result = $stmt->get_result();

        $feedback = [];
        while ($feedback_data = $result->fetch_assoc()) {
            $feedback[$feedback_data['id']] = new Feedback(
                $feedback_data['id'],
                $feedback_data['user'],
                $feedback_data['feedback'],
                $feedback_data['timestamp'],
                $feedback_data['username']
            );
        }

        return $feedback;

    }

}
?>