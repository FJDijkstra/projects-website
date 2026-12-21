<?php

use MyApp\BasePageController;

/**
 * MazeController Class
 *
 * Represents the controller for the maze-related functionality.
 */
class MazeController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
    }
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/maze/maze', [
            'vs' => isset($_GET['vs']) ? $_GET['vs'] : 0
        ]);
    }

    public function get_title(): string
    {
        return "Maze";
    }
}