<?php

use MyApp\BasePageController;
use MyApp\MazeData;

/**
 * MazeController Class
 *
 * Represents the controller for the memory-navigation-related functionality.
 * This page shows navigation buttons to all memory related pages
 */
class MemoryNavController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/memory/memoryNav', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "(Meme)ory";
    }
}