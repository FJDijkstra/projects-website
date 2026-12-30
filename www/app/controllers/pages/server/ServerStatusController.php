<?php

use MyApp\BasePageController;

/**
 * ServerStatusController Class
 *
 * Represents the controller for the server status-related functionality.
 * This page shows the status of the minecraft server given in the .ENV
 */
class ServerStatusController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();
    }

    //display this pages content
    public function get_content()
    {
        return $this->view('pages/server/server_status', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Server Status";
    }
}