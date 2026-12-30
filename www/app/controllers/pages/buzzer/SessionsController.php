<?php

use MyApp\BasePageController;
use MyApp\Team;
use MyApp\BuzzerSession;
use MyApp\ErrorHandler;

/**
 * SessionsController Class
 *
 * Represents the controller for the sessions-related functionality.
 * This page allows the users to choose a session to access and logged in users can create new sessions
 */
class SessionsController extends BasePageController
{
    //the session that should be shown first in the dropdown
    private int $session_id = 0;

    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //get session if it is given
        if(isset($_GET['session'])) {
            $this->session_id = (int) $_GET['session'];
        }
    
        // Handle various actions based on GET parameters
        //actions requiring the user to be logged in
        $user = $_SESSION['user'] ?? NULL;
        if ($user != NULL && $user->role > 0) {
            //create a new session
            if(isset($_GET['sessionname'])) {
                $session = BuzzerSession::createNew($user->id, (string) $_GET['sessionname']);
                if ($session != null) {
                    ErrorHandler::addSuccess("de sessie ". $session->name . " is aangemaakt");
                    $this->session_id = $session->id;
                } else {
                    ErrorHandler::addError("het aanmaken van de sessie is mislukt");
                }
                header("location: /buzzer/sessions?session=" . $this->session_id);
                exit;
            }
            //delete a session, regular users can only delete their own sessions
            if(isset($_GET['delete'])) {
                $id = (int) $_GET['delete'];
                if ($user != NULL && ($user->role >= 4 || $user->id == BuzzerSession::getById($id)->user)){
                    BuzzerSession::deleteBuzzerSession($id);
                    header("location: /buzzer/sessions");
                    exit;
                } else {
                    ErrorHandler::addError("je hebt geen toestemming om deze sessie te verwijderen");
                }
            }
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

    //title of this page
    public function get_title(): string
    {
        return "Buzzer";
    }
}