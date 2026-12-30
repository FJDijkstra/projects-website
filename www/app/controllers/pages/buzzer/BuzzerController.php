<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\Team;
use MyApp\Buzz;

/**
 * BuzzerController Class
 *
 * Represents the controller for the buzzer-related functionality.
 * Shows the buzzer of a certain team which can be pressed to create a Buzz
 */
class BuzzerController extends BasePageController
{
    //the team of which the buzzer is shown
    private Team|NULL $team = NULL;

    //construct this controller
    public function __construct()
    {
        parent::__construct();
    
        //get team and check if it exists
        if (isset($_GET['team'])){
            $this->team = Team::getById((int) $_GET['team']);
            if ($this->team == NULL) {
                ErrorHandler::addError("kon team niet vinden, kies opnieuw");
                header("location: /buzzer/teams");
                exit;
            }
        } else {
            ErrorHandler::addError("geen team geselecteerd");
            header("location: /buzzer/teams");
            exit;
        }
        
        // Handle various actions based on GET parameters
        //create a Buzz for this team
        if (isset($_GET['buzzed'])) {
            Buzz::createNew($this->team->id);
            header("location: /buzzer?team=". $this->team->id);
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

    //title of this page
    public function get_title(): string
    {
        return "Buzzer";
    }
}