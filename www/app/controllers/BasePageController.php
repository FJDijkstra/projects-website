<?php

namespace MyApp;

use MyApp\Controller;

/**
 * BasePageController Class
 *
 * Represents the controller for the base page functionality.
 * This controller is the basis for every page
 */
abstract class BasePageController extends Controller
{

    //construct this controller
    public function __construct()
    {
        if (isset($_GET['logout'])) {
            session_destroy();
            session_start();
            ErrorHandler::addSuccess("je bent nu uitgelogd");
        }
    }

    //get body of page
    abstract public function get_content();

    //get title of page
    abstract public function get_title(): string;

    /**
     * Display the index page.
     */
    public function index()
    {
        $this->template('header', ['title' => $this->get_title()]);
        $this->template('navbar', ['title' => $this->get_title()]);
        $this->template('popups');
        $this->get_content();
        $this->template('footer');
    }
}
