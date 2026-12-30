<?php

use MyApp\BasePageController;
use MyApp\MemoryData;

/**
 * MemoryController Class
 *
 * Represents the controller for the memory-related functionality.
 * This page shows and handles the memory minigame.
 */
class MemoryController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //Handle various actions based on GET parameters
        //handle the data of a finished game
        if (isset($_POST['score']) && isset($_SESSION['user'])) {
            MemoryData::finishedGame($_SESSION['user']->id, $_POST['score']);
        }
    }

    //display this pages content
    public function get_content()
    {
        return $this->view('pages/memory/memory', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "(Meme)ory";
    }
}