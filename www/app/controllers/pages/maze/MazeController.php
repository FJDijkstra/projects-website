<?php

use MyApp\BasePageController;
use MyApp\MazeData;

/**
 * MazeController Class
 *
 * Represents the controller for the maze-related functionality.
 * This page shows and handles the maze minigame.
 */
class MazeController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //Handle various actions based on GET parameters
        //handle the data of a finished game
        if (isset($_POST['score']) && isset($_POST['size']) && isset($_SESSION['user'])) {
            MazeData::finishedGame($_SESSION['user']->id, $_POST['score'], $_POST['size']);
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/maze/maze', [
            'vs' => isset($_GET['vs']) ? $_GET['vs'] : 0
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Maze";
    }
}