<div style="height: 90%"class="overflow-y-auto">
<div class="text-center m-4 mb-5 pb-5">
<h2>Selecteer een sessie om mee te doen</h2>
<br>
<h4>Kies een sessie</h4>
<form action="/buzzer/teams" class="form-group p-4">
    <label  class="m-2 my-auto" for="team">Selecteer een sessie:</label>
    <div class="d-flex">
        <select name="session" id="session" required class='form-select m-2'>
            <?php
            foreach ($sessions as $session) {
                if ($session->id == $session_id) {
                    echo "<option selected value='$session->id'>$session->name - $session->username</option>";
                } else {
                    echo "<option value='$session->id'>$session->name - $session->username</option>";
                }
            }
            ?>
        </select>
        <input class='btn btn-primary m-2' type="submit" value="Selecteer Sessie">
    </div>
</form>

<h4>Maak een sessie aan:</h4>
<?php 
if (isset($_SESSION['user'])) {
echo '<form action="/buzzer/sessions" method="get" class="form-group p-4">
    <input type="hidden" name="session" value="<?= $session_id ?>">
    <label  class=" m-2 my-auto" for="sessionname">Wat is de sessienaam?</label>
    <div class="d-flex">
        <input type="text" id="sessionname" name="sessionname" placeholder="Vul hier je sessienaam in..." class="form-control m-2" minlength="1" maxlength="20">
        <input class="btn btn-primary m-2" type="submit" value="Toevoegen">
    </div>
</form>';
} else {
    echo "<p>Log in om een sessie aan te maken!</p>";
}
?>
</div>
</div>