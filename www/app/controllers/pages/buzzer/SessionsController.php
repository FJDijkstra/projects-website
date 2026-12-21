<?php

use MyApp\BasePageController;
use MyApp\Team;
use MyApp\BuzzerSession;
use MyApp\ErrorHandler;

/**
 * SessionsController Class
 *
 * Represents the controller for the sessions-related functionality.
 */
class SessionsController extends BasePageController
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
    
        if(isset($_GET['sessionname'])) {
            $session = BuzzerSession::createNew($_SESSION['user']->id, (string) $_GET['sessionname']);
            if ($session != null) {
                $this->session_id = $session->id;
            }
            header("location: /buzzer/sessions?session=" . $this->session_id);
            exit;
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/buzzer/sessions', [
            'session_id' => $this->session_id,
            'sessions' => BuzzerSession::getBuzzerSessions()
        ]);
    }

    public function get_title(): string
    {
        return "Buzzer";
    }
}