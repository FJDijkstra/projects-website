<?php

use MyApp\BasePageController;
use MyApp\Counter;
use MyApp\ErrorHandler;

/**
 * CountersController Class
 *
 * Represents the controller for the counters-related functionality.
 * This page shows all the counters and lets users create new counters
 */
class CountersController extends BasePageController
{
    //construct this class
    public function __construct()
    {
        parent::__construct();
        $user = $_SESSION['user'] ?? NULL;

        //Handle various actions based on GET parameters
        //create a new counter
        if(isset($_GET['countername']) && isset($_GET['countervis'])) {
            if ($user != NULL && $user->role > 0){
                $counter = Counter::createNew($user->id, (string) $_GET['countername'], (int) $_GET['countervis']);
                if ($counter == NULL) {
                    ErrorHandler::addError("het aanmaked van de counter is mislukt");
                } else {
                    ErrorHandler::addSuccess("counter ". $counter->name ." is aangemaakt");
                }
                header("location: /counters");
                exit;
            }
        }
        //delete a counter
        if(isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            if ($user != NULL && ($user->role >= 4 || $user->id == Counter::getById($id)->user)){
                Counter::deleteCounter($id);
                header("location: /counters");
                exit;
            } else {
                ErrorHandler::addError("je hebt geen toestemming om deze counter te verwijderen");
            }
        }
    }
   
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/counter/counters', [
            'counters' => Counter::getCounters(),]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Counters";
    }
}