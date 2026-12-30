<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\User;


/**
 * LoginController Class
 *
 * Represents the controller for the login-related functionality.
 * This page allows users to login or register
 */
class LoginController extends BasePageController
{
    //construct this controller
    public function __construct()
    {
        parent::__construct();

        //Handle various actions based on GET parameters
        //register user
        if (isset($_POST['new_username'])) {
            $new_username = $_POST['new_username'];
            $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
            $new_password_repeat = isset($_POST['new_password_repeat']) ? $_POST['new_password_repeat'] : '';
            if ($new_password != $new_password_repeat) {
                ErrorHandler::addError("wachtwoorden komen niet overeen");
                header("location: /login?signup=true");
                exit;
            } else {
                if (User::getByUsername($new_username) != NULL) {
                    ErrorHandler::AddError("deze gebruikersnaam is al in gebruik");
                    header("location: /login?signup=true");
                    exit;
                }
                $user = User::createNew($new_username, $new_password);
                if ($user != NULL) {
                    $_SESSION['user'] = $user;
                    ErrorHandler::addSuccess("welkom op de website " . $new_username);
                    header("location: /home");
                    exit;
                } else {
                    ErrorHandler::addError("registreren is mislukt");
                }
            }
        }

        //login user
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        if ($username != '') {
            $user = User::getByUsername($username);
            if ($user == NULL) {
                ErrorHandler::addError("gebruiker niet gevonden");
             } else {
                $password = isset($_POST['password']) ? $_POST['password'] : '';
                if ($password == '') {
                    ErrorHandler::addError("geen wachtwoord ingevuld");
                } else {
                    if ($user->verifyPassword($password)) {
                        $_SESSION['user'] = $user;
                        header("location: /home");
                        exit;
                    } else {
                         ErrorHandler::addError("wachtwoord is niet correct");
                    }
                }
            }
        }
    }
    
    //display this pages content
    public function get_content()
    {
        return $this->view('pages/user/login', [
        ]);
    }

    //title of this page
    public function get_title(): string
    {
        return "Login";
    }
}