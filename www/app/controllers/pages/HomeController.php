<?php

use MyApp\BasePageController;

/**
 * HomeController Class
 *
 * Represents the controller for the home-related functionality.
 * This page shows the home screen
 */
class HomeController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/home', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Home";
    }
}
