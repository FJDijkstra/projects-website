<?php
namespace MyApp;

use Error;
use MyApp\Database;

//Class representing a Team, which is tied to a BuzzerSession and has Buzzes tied to it
class Team {
    //id of the team
    public int $id;

    //name of the team
    public string $name;

    //points the team has
    public int $points;

    //the buzzer session this team is part of
    public int $buzzer_session;

    //construct a Team
    function __construct(int $id, string $name, int $points, int $buzzer_session) {
        $this->id = $id;
        $this->name = $name;
        $this->points = $points;
        $this->buzzer_session = $buzzer_session;
    }

    //create a new Team
    public static function createNew(string $name, int $buzzer_session): Team|NULL {
        if ($name == "") {
            ErrorHandler::addError("geen teamnaam ingevuld");
            return NULL;
        }
        if (strlen($name) > 20) {
            ErrorHandler::addError("teamnaam is te lang");
            return NULL;
        }
        $teams = Team::getTeamsBySession($buzzer_session);
        foreach ($teams as $team) {
            if ($team->name == $name) {
                ErrorHandler::addError("dit team bestaat al");
                return NULL;
            }
        }
        Database::instance()->storeQuery("INSERT INTO `teams` (name, points, buzzer_session) VALUES (?, 0, ?)");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('si', $name, $buzzer_session);
        $stmt->execute();
        if ($stmt->insert_id) {
            return Team::getById($stmt->insert_id);
        }

        return NULL;
    }

    //get Team from database based on id
    public static function getById(int $id): Team|NULL {
        Database::instance()->storeQuery('SELECT * FROM teams WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $team_data = $stmt->get_result()->fetch_assoc();

        if ($team_data) {
            return new Team(
                $team_data['id'],
                $team_data['name'],
                $team_data['points'],
                $team_data['buzzer_session']
            );
        }

        return NULL;

    }

    //get all Teams from the database
    public static function getTeams(): array {
        Database::instance()->storeQuery('SELECT * FROM teams');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $teams = [];
        while ($team_data = $result->fetch_assoc()) {
            array_push($teams, new Team(
                $team_data['id'],
                $team_data['name'],
                $team_data['points'],
                $team_data['buzzer_session']
            ));
        }

        return $teams;
    }

    //get all teams from the database that are part of a session
    public static function getTeamsBySession(int $session_id): array {
        Database::instance()->storeQuery('SELECT * FROM teams WHERE buzzer_session = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $session_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $teams = [];
        while ($team_data = $result->fetch_assoc()) {
            array_push($teams, new Team(
                $team_data['id'],
                $team_data['name'],
                $team_data['points'],
                $team_data['buzzer_session']
            ));
        }

        return $teams;
    }

    //update the points of a team
    public function setPoints(int $points): Team|NULL {
        Database::instance()->storeQuery('UPDATE teams SET points = ? WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param(
            'ii',
            $points,
            $this->id
        );
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("veranderen van de punten is mislukt");
            return NULL;
        }

        return Team::getById($this->id);
    }

    //change the points of a team based on the amount given
    public function changePoints(int $change): Team|NULL {
        return $this->setPoints($this->points + $change);
    }

    //sets the points of all teams to 0 based on a session
    public static function clearPoints(int $session_id): void {
        Database::instance()->storeQuery('UPDATE teams SET points = 0 WHERE buzzer_session = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $session_id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("het resetten van de punten is mislukt");
        }
    }

    //delete Team from the database based on the id
    public static function deleteTeam(int $id): void {
        Buzz::deleteBuzzesFromTeam($id);
        Database::instance()->storeQuery('DELETE FROM teams WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("verwijderen van het team is mislukt");
        }
    }

    //delete all teams from the database
    public static function deleteAllTeams(): void {
        Buzz::deleteAllBuzz();
        Database::instance()->storeQuery('DELETE FROM teams');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();

         if ($stmt->errno > 0) {
            ErrorHandler::addError("verwijderen van alle teams is mislukt");
        }
    }

    //delete all teams from the database from a session
    public static function deleteTeamsBySession(int $session_id): void {
        $teams = Team::getTeamsBySession($session_id);
        foreach ($teams as $team) {
            Buzz::deleteBuzzesFromTeam($team->id);
        }
        Database::instance()->storeQuery('DELETE FROM teams WHERE buzzer_session = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $session_id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("verwijderen van alle teams van een sessie is mislukt");
        }
    }
}
?>