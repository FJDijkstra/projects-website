<?php

use MyApp\BasePageController;
use MyApp\ErrorHandler;
use MyApp\User;


/**
 * LoginController Class
 *
 * Represents the controller for the login-related functionality.
 */
class LoginController extends BasePageController
{
    public function __construct()
    {
        parent::__construct();
        //new user
        if (isset($_POST['new_username'])) {
            $new_username = $_POST['new_username'];
            $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
            $new_password_repeat = isset($_POST['new_password_repeat']) ? $_POST['new_password_repeat'] : '';
            if ($new_password != $new_password_repeat) {
                ErrorHandler::addError("Wachtwoorden komen niet overeen");
                header("location: /login?signup=true");
                exit;
            } else {
                if (User::getByUsername($new_username) != NULL) {
                    ErrorHandler::AddError("Deze gebruikersnaam is al in gebruik");
                    header("location: /login?signup=true");
                    exit;
                }
                $user = User::createNew($new_username, $new_password);
                if ($user != NULL) {
                    $_SESSION['user'] = $user;
                    header("location: /home");
                    exit;
                }
            }
        }

        //login user
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        if ($username != '') {
            $user = User::getByUsername($username);
            if ($user == NULL) {
                ErrorHandler::addError("Gebruiker niet gevonden");
             } else {
                $password = isset($_POST['password']) ? $_POST['password'] : '';
                if ($password == '') {
                    ErrorHandler::addError("Geen wachtwoord ingevuld");
                } else {
                    if ($user->verifyPassword($password)) {
                        $_SESSION['user'] = $user;
                        header("location: /home");
                        exit;
                    } else {
                         ErrorHandler::addError("Wachtwoord is niet correct");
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

    public function get_title(): string
    {
        return "Login";
    }
}