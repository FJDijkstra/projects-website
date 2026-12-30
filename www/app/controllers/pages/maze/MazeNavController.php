<?php

use MyApp\BasePageController;
use MyApp\MazeData;

/**
 * MazeController Class
 *
 * Represents the controller for the maze-navigation-related functionality.
 * This page shows navigation buttons to all maze related pages
 */
class MazeNavController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/maze/mazeNav', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Maze";
    }
}