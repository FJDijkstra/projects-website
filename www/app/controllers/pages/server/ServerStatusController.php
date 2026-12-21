<?php

use MyApp\BasePageController;

/**
 * ServerStatusController Class
 *
 * Represents the controller for the server status-related functionality.
 */
class ServerStatusController extends BasePageController
{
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

    public function get_title(): string
    {
        return "Server Status";
    }
}