<?php
namespace MyApp;
use MyApp\Database;

//Class representing a user
class User {
    //id of the user
    public int $id;

    //username of the user
    public string $username;

    //hashed password of the user
    private string $password;

    //role of the user, 0 is least access, 5 is most access
    public int $role;

    //construct a User
    function __construct(int $id, string $username, string $password, int $role) {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }

    //create a new User
    public static function createNew(string $username, string $password): User|NULL {
        if ($username == "") {
            ErrorHandler::addError("Geen username ingevuld");
            return NULL;
        }
        if (User::getByUsername($username) != NULL) {
            ErrorHandler::AddError("Deze gebruikersnaam is al in gebruik");
            return NULL;
        }
        if (strlen($password < 6)) {
            ErrorHandler::AddError("Wachtwoord is te kort");
            return NULL;
        }
        $password = password_hash($password, PASSWORD_DEFAULT);
        Database::instance()->storeQuery("INSERT INTO `users` (username, password) VALUES ('$username', '$password')");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->execute();
        if ($stmt->insert_id) {
            return User::getById($stmt->insert_id);
        }

        return null;
    }

    //gets a User from the database based on id
    public static function getById(int $id): User|NULL {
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

    //gets User from the database based on the username
    public static function getByUsername(string $username): User|NULL {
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

    //gets all users from the database
    public static function getUsers(): array{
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

    //updates username of this user
    public function updateUsername(string $username): User|NULL {
        if ($username == "") {
            ErrorHandler::addError("Geen username ingevuld");
            return NULL;
        }
        Database::instance()->storeQuery("UPDATE `users` SET username = '$username' WHERE id = ?");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon gebruikersnaam niet veranderen");
            return NULL;
        }

        return  User::getById($this->id);
    }

    //change password of this user
    public function updatePassword(string $password): User|NULL {
        if (strlen($password < 6)) {
            ErrorHandler::AddError("Wachtwoord is te kort");
            return NULL;
        }
        $password = password_hash($password, PASSWORD_DEFAULT);

        Database::instance()->storeQuery("UPDATE `users` SET password = '$password' WHERE id = ?");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon wachtwoord niet veranderen");
            return NULL;
        }

        return  User::getById($this->id);
    }

    //change role of this user
    public function updateRole(int $role): User|NULL {
        if ($role < 0 || $role > 5) {
            ErrorHandler::addError("Not a valid role");
            return NULL;
        }
        Database::instance()->storeQuery("UPDATE `users` SET role = '$role' WHERE id = ?");
        $stmt = Database::instance()->prepareStoredQuery();
        $stmt->bind_param('i', $this->id);
        $stmt->execute();

        if ($stmt->errno > 0) {
            ErrorHandler::addError("kon rol niet veranderen");
            return NULL;
        }

        return  User::getById($this->id);
    }

    //checks if given password is the same as this users password
    public function verifyPassword(string $password): bool {
        return password_verify($password, $this->password);
    }
}
?>