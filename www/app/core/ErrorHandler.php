<?php

namespace MyApp;

class ErrorHandler
{
    public static function addError(string $newError){
        $_SESSION['errors'][] = $newError;
    }

    public static function addSuccess(string $newSuccess){
        $_SESSION['success'][] = $newSuccess;
    }

    public static function printErrors(): void {
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        if ($errors != []) {
            echo "<center><h2 class='text-danger'>Error</h2>\n";
            echo "<p class='text-danger'>".implode("<br />\n", $errors)."</p>\n";
            echo '</center>';
        }
        $_SESSION['errors'] = [];
    }

    public static function printSuccess(): void {
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : [];
        if ($success != []) {
            echo "<center><h2 class='text-success'>Success</h2>\n";
            echo "<p class='text-success'>".implode("<br />\n", $success)."</p>\n";
            echo '</center>';
        }
        $_SESSION['success'] = [];
    }

    public static function errorsPresent(): bool {
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        return count($errors) > 0;
    }

    public static function successPresent(): bool {
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : [];
        return count($success) > 0;
    }
}
