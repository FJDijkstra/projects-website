<?php
namespace MyApp;
use MyApp\Database;
use DateTime;
use Error;

//Class representing feedback
class Feedback {
    //the id of the feedback
    public int $id;

    //id of the user that made this feedback
    public int $userid;

    //the text that is the feedback
    public string $feedback;

    //time when the feedback was given
    public DateTime $timestamp;

    //username of the user that made this feedback
    public string $username;

    //construct a Feedback
    function __construct(int $id, int $userid, string $feedback, DateTime $timestamp, string $username) {
        $this->id = $id;
        $this->userid = $userid;
        $this->feedback = $feedback;
        $this->timestamp = $timestamp;
        $this->username = $username;
    } 

    //create new Feedback
     public static function createNew(string $feedback, int $userid): Feedback|NULL {
        if ($feedback == "") {
            ErrorHandler::addError("geen feedback ingevuld");
            return NULL;
        }
        if (strlen($feedback) > 200) {
            ErrorHandler::addError("feedback is te lang");
            return NULL;
        }
        Database::instance()->storeQuery("INSERT INTO `feedback` (feedback, user) VALUES (?, ?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('si', $feedback, $userid);
        $stmt->execute();
        if ($stmt->insert_id) {
            return Feedback::getById($stmt->insert_id);
        }

        return null;
    }

    //get feedback from the database based on id
    public static function getById(int $id): Feedback|NULL {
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
                new DateTime($feedback_data['timestamp']),
                $feedback_data['username']
            );
        }

        return NULL;

    }

    //gets all Feedback from the database
    public static function getFeedback(): array {
        Database::instance()->storeQuery('SELECT feedback.*, users.username FROM feedback LEFT JOIN users ON feedback.user = users.id');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $feedback = [];
        while ($feedback_data = $result->fetch_assoc()) {
            array_push($feedback, new Feedback(
                $feedback_data['id'],
                $feedback_data['user'],
                $feedback_data['feedback'],
                new DateTime($feedback_data['timestamp']),
                $feedback_data['username']
            ));
        }

        return $feedback;

    }

    //gets all fedback from the datbase based on the user that made it
    public static function getFeedbackByUserId(int $userid): array {
        Database::instance()->storeQuery('SELECT feedback.*, users.username FROM feedback LEFT JOIN users ON feedback.user = users.id WHERE feedback.user = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $userid);
        $stmt->execute();
        $result = $stmt->get_result();

        $feedback = [];
        while ($feedback_data = $result->fetch_assoc()) {
            array_push($feedback, new Feedback(
                $feedback_data['id'],
                $feedback_data['user'],
                $feedback_data['feedback'],
                new DateTime($feedback_data['timestamp']),
                $feedback_data['username']
            ));
        }

        return $feedback;
    }

}
?>