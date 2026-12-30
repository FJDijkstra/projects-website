<?php
namespace MyApp;
use MyApp\Database;
use DateTime;

//Class representing a buzz of a buzzer
class Buzz {
    //id of buzz
    public int $id;

    //id of team that this buzz corresponds to
    public int $team_id;

    //name of team that buzzed
    public string $team_name;

    //if the buzz has been seen
    public bool $seen;

    //timestamp of buzz
    public DateTime $timestamp;

    //construct new Buzz
    function __construct(int $id, int $team_id, string $team_name, bool $seen, DateTime $timestamp) {
        $this->id = $id;
        $this->team_id = $team_id;
        $this->team_name = $team_name;
        $this->seen = $seen;
        $this->timestamp = $timestamp;
    } 

    //creating new buzz
    public static function createNew(int $team_id): Buzz|NULL {
        Database::instance()->storeQuery("INSERT INTO `buzz` (team) VALUES (?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $team_id);
        $stmt->execute();
        if ($stmt->insert_id) {
            return Buzz::getById($stmt->insert_id);
        }
        
        return NULL;
    }

    //getting Buzz from database based on id
    public static function getById(int $id): Buzz|NULL {
        Database::instance()->storeQuery('SELECT buzz.id, buzz.team, teams.name, buzz.seen, buzz.timestamp FROM buzz LEFT JOIN teams ON buzz.team=teams.id WHERE buzz.id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $buzz_data = $stmt->get_result()->fetch_assoc();

        if ($buzz_data) {
            return new Buzz(
                $buzz_data['id'],
                $buzz_data['team'],
                $buzz_data['name'],
                $buzz_data['seen'],
                new DateTime($buzz_data['timestamp'])
            );
        }
        
        return NULL;

    }

    //getting all Buzzes from the database
    public static function getBuzzes(): array {
        Database::instance()->storeQuery('SELECT buzz.id, buzz.team, teams.name, buzz.seen, buzz.timestamp FROM buzz LEFT JOIN teams ON buzz.team=teams.id ORDER BY timestamp ASC');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $buzzes = [];
        while ($buzz_data = $result->fetch_assoc()) {
            array_push($buzzes, new Buzz(
                $buzz_data['id'],
                $buzz_data['team'],
                $buzz_data['name'],
                $buzz_data['seen'],
                new DateTime($buzz_data['timestamp'])
            ));
        }

        return $buzzes;

    }

    //getting all buzzes of a session
    public static function getBuzzesBySession(int $session_id): array {
        Database::instance()->storeQuery('SELECT buzz.id, buzz.team, teams.name, buzz.seen, buzz.timestamp FROM buzz LEFT JOIN teams ON buzz.team=teams.id WHERE teams.buzzer_session = ? ORDER BY timestamp ASC');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $session_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $buzzes = [];
        while ($buzz_data = $result->fetch_assoc()) {
            array_push($buzzes, new Buzz(
                $buzz_data['id'],
                $buzz_data['team'],
                $buzz_data['name'],
                $buzz_data['seen'],
                new DateTime($buzz_data['timestamp'])
            ));
        }

        return $buzzes;
    }

    //changes the Buzz to seen
    public function setSeen(): Buzz|NULL {
        Database::instance()->storeQuery('UPDATE buzz SET seen = 1 WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("het gezien zetten van de Buzz is mislukt");
            return NULL;
        }

        return Buzz::getById($this->id);
    }

    //delete one Buzz from the database based on id
    public static function deleteBuzz(int $id): void {
        Database::instance()->storeQuery('DELETE FROM buzz WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("het verwijderen van de Buzz is mislukt");
        }
    }

    //delete all Buzzes from the database from a single team based on id
    public static function deleteBuzzesFromTeam(int $teamId): void {
        Database::instance()->storeQuery('DELETE FROM buzz WHERE team = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $teamId);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("het verwijderen van de Buzzes van een team is mislukt");
        }
    }

    //deletes all buzzes from the database
    public static function deleteAllBuzz(): void {
        Database::instance()->storeQuery('DELETE FROM buzz');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("het verwijderen van alle Buzzes is mislukt");
        }
    }
}
?>