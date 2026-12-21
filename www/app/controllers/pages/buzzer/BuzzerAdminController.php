<?php

use MyApp\BasePageController;
use MyApp\Team;
use MyApp\Buzz;
use MyApp\BuzzerSession;
use MyApp\ErrorHandler;

/**
 * BuzzerAdminController Class
 *
 * Represents the controller for the buzzer admin functionality.
 */
class BuzzerAdminController extends BasePageController
{
    private $session_id = 0;
    public function __construct()
    {
        parent::__construct();

        //get session id from url if set
         if (isset($_GET['session_id'])) {
            $this->session_id = (int) $_GET['session_id'];
        } else {
            ErrorHandler::addError("Geen sessie geselecteerd, kies een sessie");
            header("location: /buzzer/sessions");
            exit;
        }

        //check if user is logged in and has access to this page
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            ErrorHandler::addError("Je moet ingelogd zijn om deze pagina te bekijken.");
            header("location: /home");
            exit;
        }
        if ($user->role != 5 && $user->id != BuzzerSession::getById($this->session_id)->user) {
            ErrorHandler::addError("Je hebt geen toegang tot deze pagina.");
            header("location: /buzzer/teams?session=" . $this->session_id);
            exit;
        }

        // Handle various actions based on GET parameters
        if (isset($_GET['setSeen'])) {
            Buzz::setSeen($_GET['setSeen']);
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['deleteBuzz'])) {
            Buzz::deleteBuzz($_GET['deleteBuzz']);
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['deleteAllBuzzes'])) {
            if ($_GET['deleteAllBuzzes']) {
                Buzz::deleteAllBuzz();
            }
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['deleteTeam'])) {
            Team::deleteTeam($_GET['deleteTeam']);
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['deleteAllTeams'])) {
            if ($_GET['deleteAllTeams']) {
                Team::deleteAllTeams();
            }
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['addPoint'])) {
            Team::changePoints($_GET['addPoint'], 1);
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['removePoint'])) {
            Team::changePoints($_GET['removePoint'], -1);
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['setPoints'])) {
            if (isset($_GET['newPoints'])) {
                Team::setPoints($_GET['setPoints'], $_GET['newPoints']);
            }
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
        if (isset($_GET['clearPoints'])) {
            if ($_GET['clearPoints']) {
                Team::clearPoints();
            }
            header("location: /buzzer/admin?session_id=" . $this->session_id);
            exit;
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/buzzer/buzzerAdmin', [
            'session_id' => $this->session_id,
            'session' => BuzzerSession::getById($this->session_id),
            'buzzes' => Buzz::getBuzzesBySession($this->session_id),
            'teams' => Team::getTeamsBySession($this->session_id)
        ]);
    }

    public function get_title(): string
    {
        return "Buzzer";
    }
}