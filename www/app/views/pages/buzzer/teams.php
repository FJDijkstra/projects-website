<div style="height: 90%"class="overflow-y-auto">
<div class="text-center m-4 mb-5 pb-5">
<h2>Je hebt nu geselecteerd: <?= $session->name?> van <?= $session->username ?></h2>
<br>
<h4>Selecteer welk team je bent:</h4>
<form action="/buzzer" class="form-group p-4">
    <label  class="m-2 my-auto" for="team">Welk team ben je?</label>
    <div class="d-flex">
        <select name="team" id="team" required class='form-select m-2'>
            <option disabled hidden selected value=''> <? echo (count($teams) == 0 ? 'er zijn nog geen teams om te kiezen' : 'Kies een team...'); ?></option>
            <?php
            foreach ($teams as $team) {
                echo "<option value='$team->id'>$team->name</option>";
            }
            ?>
        </select>
        <input class='btn btn-primary m-2' type="submit" value="Meedoen">
    </div>
</form>

<h4>Maak een nieuw team aan:</h4>
<form action="/buzzer/teams" method="get" class="form-group p-4">
    <input type="hidden" name="session" value="<?= $session->id ?>">
    <label  class=" m-2 my-auto" for="teamname">Wat is je teamnaam?</label>
    <div class="d-flex">
        <input type="text" id="teamname" name="teamname" placeholder="Vul hier je naam in..." class='form-control m-2' minlength="1" maxlength="20">
        <input class='btn btn-primary m-2' type="submit" value="Toevoegen">
    </div>
</form>


<?php
$user = $_SESSION['user'] ?? null;
if ($user != null && ($user->role >= 4 || $user->id == $session->user)) {
    echo "<div class='text-center m-4 mb-5 pb-5'>";
    echo "<a class='btn btn-secondary m-2' href='/buzzer/admin?session_id=$session->id'>Ga naar admin pagina</a>";
    echo "<a class='btn btn-danger m-2' onClick='setPopupConfirm(`/buzzer/sessions?delete=$session->id`, `Weet je zeker dat je <b>$session->name</b> wil verwijderen?`)'>Verwijder deze sessie</a>";
    echo "</div>";
}
?>
</div>
</div>