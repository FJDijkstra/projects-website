<?php

use MyApp\BasePageController;

/**
 * HomeController Class
 *
 * Represents the controller for the home-related functionality.
 */
class MemoryController extends BasePageController
{
   //display this pages content
    public function get_content()
    {
        return $this->view('pages/memory/memory', [
        ]);
    }

    public function get_title(): string
    {
        return "Memory";
    }
}