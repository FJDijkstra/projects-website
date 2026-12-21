<?php

use MyApp\BasePageController;
use MyApp\Team;
use MyApp\BuzzerSession;
use MyApp\ErrorHandler;

/**
 * TeamsController Class
 *
 * Represents the controller for the teams-related functionality.
 */
class TeamsController extends BasePageController
{
    private $session = null;
    public function __construct()
    {
        parent::__construct();
        $sessions = BuzzerSession::getBuzzerSessions();
        $session_id = $sessions[0]->id;
        if(isset($_GET['session'])) {
            $this->session = BuzzerSession::getById((int) $_GET['session']);
        } else {
            $this->session = BuzzerSession::getById($session_id);
        }
    
        if(isset($_GET['teamname'])) {
            Team::createNew((string) $_GET['teamname'], $this->session->id);
            ErrorHandler::addSuccess("Team " . $_GET['teamname'] . " is toegevoegd");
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

    public function get_title(): string
    {
        return "Buzzer";
    }
}