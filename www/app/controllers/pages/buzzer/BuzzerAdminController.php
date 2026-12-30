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
 * This page shows all teams in the chosen session and lets you adjust their points.
 * It also shows the buzzes made by these teams.
 */
class BuzzerAdminController extends BasePageController
{
    // The BuzzserSession viewed on this page
    private BuzzerSession|NULL $session = NULL;

    //construct the controller
    public function __construct()
    {
        parent::__construct();

        //get session id from url if set
         if (isset($_GET['session_id'])) {
            $this->session = BuzzerSession::getById((int) $_GET['session_id']);
            if ($this->session == NULL) {
                ErrorHandler::addError("kon sessie niet vinden, kies opnieuw");
                header("location: /buzzer/sessions");
                exit;
            }
        } else {
            ErrorHandler::addError("geen sessie geselecteerd, kies een sessie");
            header("location: /buzzer/sessions");
            exit;
        }

        //check if user is logged in and has access to this page
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            ErrorHandler::addError("je moet ingelogd zijn om deze pagina te bekijken.");
            header("location: /home");
            exit;
        }
        if ($user->role != 5 && $user->id != $this->session->user) {
            ErrorHandler::addError("je hebt geen toegang tot deze pagina.");
            header("location: /buzzer/teams?session=" . $this->session->id);
            exit;
        }

        // Handle various actions based on GET parameters
        //Set a Buzz as seen
        if (isset($_GET['setSeen'])) {
            $buzz = Buzz::getById((int) $_GET['setSeen']);
            $buzz->setSeen();
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //delete a Buzz
        if (isset($_GET['deleteBuzz'])) {
            Buzz::deleteBuzz($_GET['deleteBuzz']);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //delete all Buzzes
        if (isset($_GET['deleteAllBuzzes'])) {
            if ($_GET['deleteAllBuzzes']) {
                Buzz::deleteAllBuzz();
            }
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //delete a team
        if (isset($_GET['deleteTeam'])) {
            Team::deleteTeam($_GET['deleteTeam']);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //delete all teams
        if (isset($_GET['deleteAllTeams'])) {
            if ($_GET['deleteAllTeams']) {
                Team::deleteAllTeams();
            }
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //add a point to a team
        if (isset($_GET['addPoint'])) {
            $team = Team::getById((int) $_GET['addPoint']);
            $team->changePoints(1);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //remove a point from a team
        if (isset($_GET['removePoint'])) {
            $team = Team::getById((int) $_GET['removePoint']);
            $team->changePoints(-1);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //set the points of a team
        if (isset($_GET['setPoints']) && isset($_GET['newPoints'])) {
            $team = Team::getById((int) $_GET['setPoints']);
            $team->setPoints((int) $_GET['newPoints']);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
        //reset the points of all teams
        if (isset($_GET['clearPoints'])) {
            Team::clearPoints($this->session->id);
            header("location: /buzzer/admin?session_id=" . $this->session->id);
            exit;
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/buzzer/buzzerAdmin', [
            'session_id' => $this->session->id,
            'session' => $this->session,
            'buzzes' => Buzz::getBuzzesBySession($this->session->id),
            'teams' => Team::getTeamsBySession($this->session->id)
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Buzzer";
    }
}