<div class="text-center">
    <h1 class="m-4">Wat wil je doen?</h1>
    <?
    if (!isset($_SESSION['user'])) {
        echo "<p class='text-danger'>Je bent niet ingelogd, dus je scores zullen niet worden opgeslagen</p>";
    }
    ?>
    <a class="btn btn-primary w-75 mx-auto m-3 fs-1" href="/maze"><i class="bi bi-person-fill"></i> 1 Speler</a>
    <a class="btn btn-primary w-75 mx-auto m-3 fs-1" href="/maze?vs=1"><i class="bi bi-people-fill"></i> 2 Speler</a>
    <a class="btn btn-primary w-75 mx-auto m-3 fs-1" href="/maze/leaderboard/"><i class="bi bi-award-fill"></i> Leaderboard</a>
</div>