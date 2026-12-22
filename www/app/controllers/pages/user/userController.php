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
        $new_username = isset($_POST['new_username']) ? $_POST['new_username'] : '';
        if ($new_username != '') {
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            if ($user->verifyPassword($password)) {
                $user = $user->updateProfile($new_username, $password);
                $_SESSION['user'] = $user;
                ErrorHandler::addSuccess("Gebruikersnaam succesvol veranderd");
            } else {
               ErrorHandler::addError("Verkeerde wachtwoord");
            }
        }

        //new password
        $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        if ($new_password != '') {
            $old_password = isset($_POST['old_password']) ? $_POST['old_password'] : '';
            if ($user->verifyPassword($old_password)) {
                $user = $user->updateProfile($user->username, $new_password);
                $_SESSION['user'] = $user;
                ErrorHandler::addSuccess("Wachtwoord succesvol veranderd");
            } else {
               ErrorHandler::addError("Verkeerde wachtwoord");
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