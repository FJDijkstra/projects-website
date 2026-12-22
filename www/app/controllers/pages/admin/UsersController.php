<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\User;

/**
 * UsersController Class
 *
 * Represents the controller for the users-related functionality.
 */
class UsersController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
        $user = $_SESSION['user'] ?? NULL;
        if ($user == NULL || $user->role != 5) {
            ErrorHandler::addError("Je hebt geen toegang tot deze pagina");
            header("location: /home");
            exit;
        }
        if(isset($_GET['userid']) && isset($_GET['userrole'])) {
            $user = User::getById((int) $_GET['userid']);
            $user->updateRole((int) $_GET['userrole']);
            header("location: /admin/users");
            exit;
        }
    }
   
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/admin/users', [
            'users' => User::getUsers()]);
    }

    public function get_title(): string
    {
        return "Users";
    }
}