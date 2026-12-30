<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\Counter;

/**
 * CounterController Class
 *
 * Represents the controller for the counter-related functionality.
 * This page shows the selected counter and lets users change the value
 */
class CounterController extends BasePageController
{
    //the selected counter
    private Counter|NULL $counter = NULL;

    //construct this controller
    public function __construct()
    {
        parent::__construct();
        //check if there is a counter given in the GET and if it exists
        if (isset($_GET['counter'])) {
            $this->counter = Counter::getById((int) $_GET['counter']);
            if ($this->counter == NULL) {
                ErrorHandler::addError("kon de geselcteerde counter niet vinden, kies opnieuw");
                header("location: /counters");
                exit;
            }
        } else {
            ErrorHandler::addError("je hebt geen counter geselecteerd");
            header("location: /counters");
            exit;
        }
        
        //check if the user has access to the counter
        $user = $_SESSION['user'] ?? NULL;
        if ($this->counter->visibility != Counter::OTHERS_ALL && ($user == NULL || ($this->counter->user != $user->id && $user->role < 4))){
            ErrorHandler::addError("je hebt geen toegang tot deze counter");
            header("location: /counters");
            exit;
        }

        //Handle various actions based on GET parameters
        //increment the value
        if (isset($_GET['increment'])) {
            $this->counter->incrementCounter($_GET['increment']);
            header("location: /counter?counter=" . $this->counter->id);
            exit;
        }
        //decrement the value
        if (isset($_GET['decrement'])) {
            $this->counter->decrementCounter($_GET['decrement']);
            header("location: /counter?counter=" . $this->counter->id);
            exit;
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/counter/counter', [
            'countername' => $this->counter->name,
            'counterid' => $this->counter->id,]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Counter";
    }
}