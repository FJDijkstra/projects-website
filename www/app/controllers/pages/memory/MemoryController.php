<?php

use MyApp\BasePageController;
use MyApp\MemoryData;

/**
 * MemoryController Class
 *
 * Represents the controller for the memory-related functionality.
 */
class MemoryController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();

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

    public function get_title(): string
    {
        return "(Meme)ory";
    }
}