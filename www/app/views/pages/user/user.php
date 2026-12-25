<div class="text-center m-4 h-100 d-flex flex-column form-group">
   <h1>Verander gebruikersnaam</h1>
   <form method="POST">
        <label for="password">Wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="password" name="password">
        <label for="new_username">Nieuwe gebruikersnaam:</label>
        <input class="form-control m-2 mx-auto w-75" type="text" id="new_username" name="new_username">
        <div class="m-4"><input class="btn btn-primary min-w-25" type="submit" value="Verander gebruikersnaam"></div>
    </form>
    <h1>Verander wachtwoord</h1>
    <form method="POST">
        <label for="old_password">Oude wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="old_password" name="old_password">
        <label for="new_password">Nieuw wachtwoord:</label>
        <input class="form-control m-2 mx-auto w-75" type="password" id="new_password" name="new_password" minlength="6">
        <div class="m-4"><input class="btn btn-primary min-w-25" type="submit" value="Verander wachtwoord">
    </form>
</div>