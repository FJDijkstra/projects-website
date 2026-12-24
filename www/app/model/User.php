<?php
namespace MyApp;
use MyApp\Database;

class User {
    public $id;
    public $username;
    private $password;

    public $role;



    function __construct($id, $username, $password, $role) {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }

    public static function getById(int $id) {
        Database::instance()->storeQuery('SELECT * FROM users WHERE id = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $user_data = $stmt->get_result()->fetch_assoc();

        if ($user_data) {
            return new User(
                $user_data['id'],
                $user_data['username'],
                $user_data['password'],
                $user_data['role']
            );
        }

        return NULL;

    }

    public static function getByUsername(string $username) {
        Database::instance()->storeQuery('SELECT * FROM users WHERE username = ?');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user_data = $stmt->get_result()->fetch_assoc();

        if ($user_data) {
            return new User(
                $user_data['id'],
                $user_data['username'],
                $user_data['password'],
                $user_data['role']
            );
        }

        return NULL;

    }

    public static function getUsers(){
        Database::instance()->storeQuery('SELECT * FROM users ORDER BY username');
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($user_data = $result->fetch_assoc()) {
            array_push($users, new User(
                $user_data['id'],
                $user_data['username'],
                $user_data['password'],
                $user_data['role'],
            ));
        }

        return $users;
    }

    public static function createNew(string $username, string $password) {
        if ($username == "") {
            ErrorHandler::addError("Geen username ingevuld");
            return NULL;
        }
        if ($password == "") {
            ErrorHandler::addError("Geen password ingevuld");
            return NULL;
        }
        if (strlen($password) > 20) {
            ErrorHandler::addError("Password is te lang");
            return NULL;
        }
        if (strlen($password < 5)) {
            ErrorHandler::addError("Password is te kort");
            return NULL;
        }
        if (User::getByUsername($username) != NULL) {
            ErrorHandler::AddError("Deze gebruikersnaam is al in gebruik");
            return NULL;
        }
        Database::instance()->storeQuery("INSERT INTO `users` (username, password) VALUES ('$username', '$password')");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return User::getById($stmt->insert_id);
        }

        return null;
    }

    public function updateProfile(string $username, string $password) {
        if ($username == "") {
            ErrorHandler::addError("Geen username ingevuld");
            return NULL;
        }
        if ($password == "") {
            ErrorHandler::addError("Geen password ingevuld");
            return NULL;
        }
        if (strlen($password) > 20) {
            ErrorHandler::addError("Password is te lang");
            return NULL;
        }
        if (strlen($password < 5)) {
            ErrorHandler::addError("Password is te kort");
            return NULL;
        }
        Database::instance()->storeQuery("UPDATE `users` SET username = '$username', password = '$password' WHERE id = ?");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();
        return  User::getById($this->id);
    }

    public function updateRole(int $role) {
        if ($role < 0 || $role > 5) {
            ErrorHandler::addError("Not a valid role");
            return NULL;
        }
        Database::instance()->storeQuery("UPDATE `users` SET role = '$role' WHERE id = ?");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();
        return  User::getById($this->id);
    }

    public function verifyPassword(string $password): bool {
        return $this->password === $password;
    }
}
?>