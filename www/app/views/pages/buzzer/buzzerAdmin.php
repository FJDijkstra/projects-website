<script>
var session_id = 0;
$(document).ready(function(){
    session_id = $("#session_id").val();
    $("#buzzList").load("/api/buzzList.php?session_id=" + session_id);
    setInterval(() => {
        session_id = $("#session_id").val()
        $("#buzzList").load("/api/buzzList.php?session_id=" + session_id);
    }, 2000);
});
</script>
<input type="hidden" id="session_id" name="session_id" value="<?= $session_id ?>">
<div class="w-100 h-100 d-flex flex-column align-items-center">
<h1><?= $session->name ?></h1>
<h2 class="p-2">Recente Buzzes</h2>
<div id="buzzList" class="m-2 py-2 w-75 h-25 bg-white border rounded-2 container text-center overflow-auto "><p>Loading....</p></div>
<a class="btn btn-danger" href="?deleteAllBuzzes=1&session_id=<?= $session_id ?>">Verwijder buzzes</a>
<h2 class="mt-4 p-2">Teams</h2>
<div id="teamList" class="m-2 py-3 w-75 h-25 bg-white border rounded-2 container text-center overflow-auto ">
<?php
if ($teams == []) {
    echo "<p class='text-muted'>Het wordt een rustig potje, er zijn geen teams</p>";
}
foreach ($teams as $key => $team) {
    echo "<li class='row align-items-center'>";
    echo "<span class='fw-bold col-5 text-start'>$team->name </span>";
    echo "<span class='col-5 text-end d-flex flex-row align-items-center'>";
    echo "<span class='flex-fill text-end float-start'><a class='m-1 btn btn-danger' href='?removePoint=$team->id&session_id=$session_id'><i class='fs-5 bi bi-dash'></i></a></span>";
    echo "<span class='text-muted flex-fill'><form>";
    echo "<input type='hidden' value='$session_id' id='session_id' name='session_id'>";
    echo "<input type='hidden' value='$team->id' id='setPoints' name='setPoints'>";
    echo "<input class='form-control text-center' type='number' id='newPoints' name='newPoints' onChange='this.form.submit()' value='$team->points'>";
    echo "</form></span>";
    echo "<span class='flex-fill text-end float-end'><a class='m-1 btn btn-success' href='?addPoint=$team->id&session_id=$session_id'><i class='fs-5 bi bi-plus'></i></a></span></span>";
    echo "<span class='col-2 text-end'><a class='m-1 btn btn-danger' onClick='setPopupConfirm(`?deleteTeam=$team->id&session_id=$session_id`, `Weet je zeker dat je <b>$team->name</b> wil verwijderen?`)'><i class='fs-5 bi bi-trash-fill'></i></a></span>";
    echo "</li>";
    if ($key != array_key_last($teams)) {
        echo "<hr class='m-1'>";
    }
}
?>
</div>
<span>
<a class="btn btn-primary" onClick='setPopupConfirm(`?clearPoints=1&session_id=<?= $session_id ?>`, `Weet je zeker dat je <b>alle scores</b> wil resetten?`)'>Reset Scores</a>
<a class="btn btn-danger"  onClick='setPopupConfirm(`?deleteAllTeams=1&session_id=<?= $session_id ?>`, `Weet je zeker dat je <b>alle teams</b> wil verwijderen?`)'>Verwijder alle teams</a>
</span>
</div>