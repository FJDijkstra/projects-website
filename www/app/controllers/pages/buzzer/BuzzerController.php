<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\Team;
use MyApp\Buzz;

/**
 * BuzzerController Class
 *
 * Represents the controller for the buzzer-related functionality.
 */
class BuzzerController extends BasePageController
{
    private Team $team;
    public function __construct()
    {
        parent::__construct();
        
        $team = NULL;
        $teamid = isset($_GET['team']) ? (int) $_GET['team'] : 0;
        if ($teamid > 0) {
            $team = Team::getById($teamid);
        }
        if ($team == NULL) {
            ErrorHandler::addError("Je team is verwijderd, kies een ander team");
            header("location: /buzzer/teams");
            exit;
        }
        $this->team = $team;
        if (isset($_GET['buzzed'])) {
            Buzz::createNew($teamid);
            header("location: /buzzer?team=$teamid");
            exit;
        }
    }
   
    //display this pages content
    public function get_content()
    {
       return $this->view('pages/buzzer/buzzer', [
        'teamname' => $this->team->name,
        'teamid' => $this->team->id,]);
    }

    public function get_title(): string
    {
        return "Buzzer";
    }
}