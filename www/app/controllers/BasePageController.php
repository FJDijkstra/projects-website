<?php

namespace MyApp;
use MyApp\Controller;

/**
 * BasePageController Class
 *
 * Represents the controller for the base page functionality.
 */
abstract class BasePageController extends Controller
{

    public function __construct()
    {
        if (isset($_GET['logout'])) {
            unset($_SESSION['user']);
            header("location: /");
            exit;
        }
    }

    abstract public function get_content();

    abstract public function get_title(): string;

    /**
     * Display the index page.
     */
    public function index()
    {
        $this->template('header', ['title' => $this->get_title()]);
        $this->template('navbar', ['title' => $this->get_title()]);
        $this->template('errors');
        $this->get_content();
        $this->template('footer');
    }
}
