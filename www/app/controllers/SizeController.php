<?php

use MyApp\Controller;

/**
 * SizeController Class
 *
 * Represents the controller for the size-related functionality.
 */
class SizeController extends Controller
{
    /**
     * Display the index page.
     */
    public function index()
    {
        $data['title'] = "Size";
        $this->template('header', $data);
        $this->template('navbar', $data);
        $this->template('errors', $data);
        $this->view('size', $data);
        $this->template('footer');
    }
}