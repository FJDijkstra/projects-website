<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\User;

/**
 * UsersController Class
 *
 * Represents the controller for the users-related functionality.
 * The owner can view all users and their roles, they can also change the role each user has.
 */
class UsersController extends BasePageController
{
    //construct the controller
    public function __construct()
    {
        parent::__construct();
        //check if the user is logged in and is the owner
        $user = $_SESSION['user'] ?? NULL;
        if ($user == NULL || $user->role != 5) {
            ErrorHandler::addError("je hebt geen toegang tot deze pagina");
            header("location: /home");
            exit;
        }

        // Handle various actions based on GET parameters
        //change the role of a user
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

    //title of the page
    public function get_title(): string
    {
        return "Users";
    }
}