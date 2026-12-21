<?php

use MyApp\BasePageController;

/**
 * SizeController Class
 *
 * Represents the controller for the size-related functionality.
 */
class SizeController extends BasePageController
{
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

    public function get_title(): string
    {
        return "Size";
    }
}