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
    private $session_id = 0;
    public function __construct()
    {
        parent::__construct();
        $sessions = BuzzerSession::getBuzzerSessions();
        $this->session_id = $sessions[count($sessions) - 1]->id;
        if(isset($_GET['session'])) {
            $this->session_id = (int) $_GET['session'];
        }
    
        if(isset($_GET['teamname'])) {
            Team::createNew((string) $_GET['teamname'], $this->session_id);
            header("location: /buzzer/teams?session=" . $this->session_id);
            exit;
        }
        if(isset($_GET['sessionname']) && isset($_GET['sessionpassword'])) {
            $session = BuzzerSession::createNew((string) $_GET['sessionname'], (string) $_GET['sessionpassword']);
            if ($session != null) {
                $this->session_id = $session->id;
            }
            header("location: /buzzer/teams?session=" . $this->session_id);
            exit;
        }
        if(isset($_GET['password'])) {
            if ($_GET['password'] == BuzzerSession::checkPassword($this->session_id, (string) $_GET['password'])) {
                header("location: /buzzer/admin?session_id=" . $this->session_id);
                exit;
            } else {
                ErrorHandler::addError("Verkeerd wachtwoord, probeer opnieuw");
                header("location: /buzzer/teams?session=" . $this->session_id);
                exit;
            }
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/buzzer/teams', [
            'session_id' => $this->session_id,
            'sessions' => BuzzerSession::getBuzzerSessions(),
            'teams' => Team::getTeamsBySession($this->session_id),
        ]);
    }

    public function get_title(): string
    {
        return "Buzzer";
    }
}