<div class="w-100 h-100 d-flex flex-column">
    <h1 class="text-center">Users</h1>
    <div class="mx-auto w-75 h-75 bg-white border rounded-2 container text-center p-2 overflow-auto">
    <?php
        if ($users == []) {
            echo "<p class='text-muted'>De website heeft nog geen gebruikers</p>";
        }
        foreach ($users as $key => $user) {
            echo "<div class='m-1 row'><span class='col-6'>$user->username</span>";
            echo "<span class='col-6'><form><input type='number' hidden id='userid' name='userid' value=$user->id>";
            echo "<select name='userrole' id='userrole' required class='form-select m-2 col-4' onChange='this.form.submit()'>";
            echo "<option value='0' ". ($user->role == 0 ? 'selected' : '') .">Geen rechten</option>";
            echo "<option value='1' ". ($user->role == 1 ? 'selected' : '') .">Normale gebruiker</option>";
            echo "<option value='2' ". ($user->role == 2 ? 'selected' : '') .">Speciale gebruiker</option>";
            echo "<option value='3' ". ($user->role == 3 ? 'selected' : '') .">Bewerker</option>";
            echo "<option value='4' ". ($user->role == 4 ? 'selected' : '') .">Admin</option>";
            echo "<option value='5' ". ($user->role == 5 ? 'selected' : '') .">Eigenaar</option>";
            echo "</select></form></span></div>";
            if ($key != array_key_last($users)) {
                echo "<hr>";
            }
        }
    ?>
    </div>
</div>