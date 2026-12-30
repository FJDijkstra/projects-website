<div class="text-center">
    <h1 class="m-4">Wat wil je doen?</h1>
    <?
    if (!isset($_SESSION['user'])) {
        echo "<p class='text-danger'>Je bent niet ingelogd, dus je scores zullen niet worden opgeslagen</p>";
    }
    ?>
    <a class="btn btn-primary w-75 mx-auto m-3 fs-1" href="/memory"><i class="bi bi-joystick"></i> Spelen</a>
    <a class="btn btn-primary w-75 mx-auto m-3 fs-1" href="/memory/leaderboard/"><i class="bi bi-award-fill"></i> Leaderboard</a>
</div>