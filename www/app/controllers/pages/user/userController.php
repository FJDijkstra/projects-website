<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;


/**
 * UserController Class
 *
 * Represents the controller for the user-related functionality.
 */
class UserController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
        //check if user is logged in
        $user = $_SESSION['user'] ?? null;
        if ($user == null) {
            ErrorHandler::addError("Je moet ingelogd zijn om deze pagina te bekijken.");
            header("location: /home");
            exit;
        }

        //new username
        if (isset($_POST['new_username'])) {
            $new_username =  $_POST['new_username'];
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            if ($user->verifyPassword($password)) {
                $user = $user->updateUsername($new_username);
                $_SESSION['user'] = $user;
            } else {
               ErrorHandler::addError("Verkeerde wachtwoord");
               header("location: /user");
               exit;
            }
        }

        //new password
        if (isset($_POST['new_password'])) {
            $new_password =  $_POST['new_password'];
            $old_password = isset($_POST['old_password']) ? $_POST['old_password'] : '';
            if ($user->verifyPassword($old_password)) {
                $user = $user->updatePassword($new_password);
                $_SESSION['user'] = $user;
            } else {
                ErrorHandler::addError("Verkeerde wachtwoord");
                header("location: /user");
                exit;
            }
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/user/user', [
        ]);
    }

    public function get_title(): string
    {
        return "Gebruiker";
    }
}