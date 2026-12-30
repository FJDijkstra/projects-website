<?php

use MyApp\BasePageController;
use MyApp\Team;
use MyApp\BuzzerSession;
use MyApp\ErrorHandler;

/**
 * TeamsController Class
 *
 * Represents the controller for the teams-related functionality.
 * This page shows all the teams that are part of the selected session.
 * Users can choose one of the teams to play or create a new team.
 */
class TeamsController extends BasePageController
{
    //the selected session
    private BuzzerSession|NULL $session = NULL;

    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //get the selected session and check if it exists
        if(isset($_GET['session'])) {
            $this->session = BuzzerSession::getById((int) $_GET['session']);
            if ($this->session == NULL) {
                ErrorHandler::addError("kon de geselecteerde sessie niet vinden, kies opnieuw");
                header("location: /buzzer/sessions");
                exit;
            }
        } else {
            ErrorHandler::addError("geen sessie geselecteerd");
            header("location: /buzzer/sessions");
            exit;
        }

        //Handle various actions based on GET parameters
        //create a new team
        if(isset($_GET['teamname'])) {
            $team = Team::createNew((string) $_GET['teamname'], $this->session->id);
            if ($team == NULL){
                ErrorHandler::addError("het aanmaken van het team is mislukt");
            } else {
                ErrorHandler::addSuccess("Team ". $team->name ." is toegevoegd");
            }
            header("location: /buzzer/teams?session=" . $this->session->id);
            exit;
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/buzzer/teams', [
            'session' => $this->session,
            'teams' => Team::getTeamsBySession($this->session->id),
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Buzzer";
    }
}