<div class="text-center m-4 h-100 d-flex flex-column form-group">
<?php
    $signup= isset($_GET['signup']) ? true : false;

if ($signup == true) {
   echo "<h1>Registreer</h1>";
   echo '<form method="POST" action="/login?signup=true">
        <label for="new_username">Gebruikersnaam:</label>
        <input class="form-control m-2 mx-auto w-75" type="text" id="new_username" name="new_username">
        <label for="new_password">Wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="new_password" name="new_password" minlength="6">
        <label for="new_password_confirm">Herhaal Wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="new_password_repeat" name="new_password_repeat">
        <div class="m-4"><input class="btn btn-primary w-25" type="submit" value="Registreer">
        <a class="btn btn-secondary w-25" href="/login">Log in</a></div>
    </form>';
} else {
    echo "<h1>Log in</h1>";
    echo '<form method="POST" action="/login">
        <label for="username">Gebruikersnaam:</label>
        <input class="form-control m-2 mx-auto w-75" type="text" id="username" name="username">
        <label for="password">Wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="password" name="password">
        <div class="m-4"><input class="btn btn-primary w-25" type="submit" value="Log in">
        <a class="btn btn-secondary w-25" href="/login?signup=true">Registreer</a> </div>
    </form>';
}

?>
</div>