<?php

use MyApp\BasePageController;
use MyApp\Counter;

/**
 * HomeController Class
 *
 * Represents the controller for the home-related functionality.
 */
class CountersController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
        if(isset($_GET['countername'])) {
            Counter::createNew((string) $_GET['countername']);
            header("location: /counters");
            exit;
        }
        if(isset($_GET['delete'])) {
            Counter::deleteCounter((int) $_GET['delete']);
            header("location: /counters");
            exit;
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