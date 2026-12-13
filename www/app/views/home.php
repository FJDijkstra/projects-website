
<div class="mx-auto text-center p-2">
    <h1>Welkom op mijn server!</h1>
    <?php
    if (isset($_SESSION['user'])) {
        echo "<h3>Welkom, " . $_SESSION['user']->username . "!</h3>";
    } else {
        echo "<h3>Je bent niet ingelogd.</h3>";
    }
    ?>
</div>
