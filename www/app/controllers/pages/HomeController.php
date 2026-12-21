<?php

use MyApp\BasePageController;

/**
 * HomeController Class
 *
 * Represents the controller for the home-related functionality.
 */
class HomeController extends BasePageController
{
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

    public function get_title(): string
    {
        return "Home";
    }
}
