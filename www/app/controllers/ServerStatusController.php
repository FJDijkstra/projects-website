<?php

use MyApp\BasePageController;

/**
 * ServerStatusController Class
 *
 * Represents the controller for the server status-related functionality.
 */
class ServerStatusController extends BasePageController
{
    //display this pages content
    public function get_content()
    {
        return $this->view('server_status', [
        ]);
    }

    public function get_title(): string
    {
        return "Server Status";
    }
}