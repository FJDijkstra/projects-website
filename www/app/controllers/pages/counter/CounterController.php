<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\Counter;

/**
 * CounterController Class
 *
 * Represents the controller for the counter-related functionality.
 */
class CounterController extends BasePageController
{
    private Counter $counter;
    public function __construct()
    {
        parent::__construct();
        //check if there is a counter given in the GET
        if (!isset($_GET['counter'])) {
            ErrorHandler::addError("Je hebt geen counter geselecteerd");
            header("location: /counters");
            exit;
        }
        //check if the counter exists
        $counterid = (int) $_GET['counter'];
        $counter = Counter::getById($counterid);
        if ($counter == NULL) {
            ErrorHandler::addError("Deze counter bestaat niet");
            header("location: /counters");
            exit;
        }
        //check if the user has access to the counter
        $user = $_SESSION['user'] ?? NULL;
        if ($counter->visibility != Counter::OTHERS_ALL && ($user == NULL || ($counter->user != $user->id && $user->role < 4))){
            ErrorHandler::addError("Je hebt geen toegang tot deze counter");
            header("location: /counters");
            exit;
        }
        $this->counter = $counter;
        if (isset($_GET['increment'])) {
            Counter::incrementCounter($counterid, $_GET['increment']);
            header("location: /counter?counter=$counterid");
            exit;
        }
        if (isset($_GET['decrement'])) {
            Counter::decrementCounter($counterid, $_GET['decrement']);
            header("location: /counter?counter=$counterid");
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

    public function get_title(): string
    {
        return "Counter";
    }
}