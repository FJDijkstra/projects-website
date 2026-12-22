<?php

use MyApp\BasePageController;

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
    }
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