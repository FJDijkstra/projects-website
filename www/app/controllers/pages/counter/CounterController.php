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
        $counter = NULL;
        $counterid = isset($_GET['counter']) ? (int) $_GET['counter'] : 0;
        if ($counterid > 0) {
            $counter = Counter::getById($counterid);
        }
        if ($counter == NULL) {
            ErrorHandler::addError("Deze counter bestaat niet");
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