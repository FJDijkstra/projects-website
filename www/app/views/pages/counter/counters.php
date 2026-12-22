<?php 
    use MyApp\Counter;
    $filtered = [];
    $user_role = isset($_SESSION['user']) ? $_SESSION['user']->role : 0;
    $user_id = isset($_SESSION['user']) ? $_SESSION['user']->id : -1;
    if ($user_role >= 4){
        $filtered = $counters;
    } else {
        foreach ($counters as $counter) {
            if ($counter->visibility != Counter::OTHERS_NONE || $user_id == $counter->user) {
                array_push($filtered, $counter);
            }
        }
    }
?>

<div class="text-center m-4 h-100">
<h1>Counters</h1>
<div class="h-50 overflow-y-auto mb-5">
<div class="d-flex flex-column justify-content-center">
<?php
    foreach ($filtered as $counter) {
        $editable = $counter->visibility == Counter::OTHERS_ALL || $user_role >= 4 || $user_id == $counter->user;
        echo "<div class='counter-bar btn ". ($editable ? 'btn-primary' : 'btn-secondary') . " d-flex flex-row m-1'>";
        if ($editable) {
            echo "<a href='/counter?counter=$counter->id' class='counter-name w-75 h-100 m-2'>$counter->name</a>";
        } else {
            echo "<p class='counter-name w-75 h-100 m-2'>$counter->name</p>";
        }
        echo "<div class='counter-value w-25 bg-white m-2'>$counter->value</div>";
        if ($user_role >= 4 || $user_id == $counter->user) {
            echo "<a onclick='deleteCounterButton($counter->id)' class='btn btn-danger m-2'><i class='fs-6 fa fa-trash'></i></a>";
        }
        echo "</div>";
    }
?>
</div>
</div>
<h4 class="mb-0">Maak een counter aan:</h4>
<?php
if (!isset($_SESSION['user'])){
    echo "<p>Log in om een counter aan te maken!</p>";
}
?>
<form action="/counters" method="get" class="form-group p-2" <? echo !isset($_SESSION['user']) ? 'hidden' : ''; ?>>
    <label  class=" m-1 my-auto" for="countername">Voeg een counter toe:</label>
    <div class="d-flex">
        <input type="text" id="countername" name="countername" placeholder="type hier de naam" class='form-control m-2' minlength="1" maxlength="20">
    </div>
    <label  class=" m-1 my-auto" for="countervis">Kies de zichtbaarheid:</label>
    <div class="d-flex">
        <select name="countervis" id="countervis" required class='form-select m-2'>
            <option hidden disabled selected>Kies een optie...</option>
            <option value="<? echo Counter::OTHERS_ALL; ?>">Iedereen heeft toegang</option>
            <option value="<? echo Counter::OTHERS_VIEW; ?>">Iedereen kan de counter zien</option>
            <option value="<? echo Counter::OTHERS_NONE; ?>">Alleen jij kan de counter zien</option>
        </select>
        <input class='btn btn-primary m-2' type="submit" value="Toevoegen">
    </div>
</form>
</div>

<script>
    function deleteCounterButton(id) {
        if (confirm("Weet je zeker dat je deze counter wilt verwijderen?")) {
            window.location.href = "/counters?delete=" + id;
        }
    }
</script>