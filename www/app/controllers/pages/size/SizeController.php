<?php

use MyApp\BasePageController;

/**
 * SizeController Class
 *
 * Represents the controller for the size-related functionality.
 * This page shows the dimensions of your window.
 */
class SizeController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/size/size', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Size";
    }
}