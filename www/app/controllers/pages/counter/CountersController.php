<?php

use MyApp\BasePageController;
use MyApp\Counter;
use MyApp\ErrorHandler;

/**
 * CountersController Class
 *
 * Represents the controller for the counters-related functionality.
 */
class CountersController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
        $user = $_SESSION['user'] ?? NULL;
        if(isset($_GET['countername']) && isset($_GET['countervis'])) {
            if ($user != NULL){
                Counter::createNew($user->id, (string) $_GET['countername'], (int) $_GET['countervis']);
                header("location: /counters");
                exit;
            }
        }
        if(isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            if ($user != NULL && ($user->role >= 4 || $user->id == Counter::getById($id)->user)){
                Counter::deleteCounter($id);
                header("location: /counters");
                exit;
            } else {
                ErrorHandler::addError("Je hebt geen toestemming om deze counter te verwijderen");
            }
        }
    }
   
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/counter/counters', [
            'counters' => Counter::getCounters(),]);
    }

    public function get_title(): string
    {
        return "Counters";
    }
}