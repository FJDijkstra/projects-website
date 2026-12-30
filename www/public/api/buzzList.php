<?php
require_once __DIR__ . '/../../app/model/Buzz.php';
require_once __DIR__ . '/../../app/core/Database.php';
require_once __DIR__ . '/../../app/config/Config.php';


use MyApp\Buzz;
$session_id = (int) $_GET['session_id'] ?? 0;
$buzzes = Buzz::getBuzzesBySession($session_id);
if ($buzzes == []) {
    echo "<p class='text-muted'>Er is nog niet veel actie, er zijn geen buzzes</p>";
}
foreach ($buzzes as $key => $buzz) {
    $datetime1 = $buzz->timestamp;
    $datetime2 = new DateTime("now");
    $interval = $datetime1->diff($datetime2);
    echo "<li class='m-0 row align-items-center". ($buzz->seen ? " text-black-50" : "") ."'>";
    echo "<span class='fw-bold col text-start'>$buzz->team_name </span>";
    echo "<span class='text-muted small col'>". $interval->format('%i minutes %s seconds ago') ."</span>";
    echo "<span class='m-1 col-1 text-center'><a class='m-1 btn";
    echo $buzz->seen ? " btn-secondary" : " btn-success";
    echo"' href='?setSeen=$buzz->id&session_id=$session_id'><i class='fs-5 bi bi-check'></i></a></span>";
    echo "<span class='m-1 col-1 text-center'><a class='m-1 btn btn-danger' href='?deleteBuzz=$buzz->id&session_id=$session_id'><i class='fs-5 bi bi-trash-fill'></i></a></span>";
    echo "</li>";
    if ($key != array_key_last($buzzes)) {
        echo "<hr class='m-0'>";
    }
}
?>