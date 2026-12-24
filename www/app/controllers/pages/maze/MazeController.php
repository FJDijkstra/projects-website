<?php

use MyApp\BasePageController;
use MyApp\MazeData;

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

    public function get_title(): string
    {
        return "Maze";
    }
}