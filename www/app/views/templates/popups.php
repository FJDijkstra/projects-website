<script>
    function setPopupConfirm(link, text) {
        document.getElementById(`popup-message`).innerHTML = text;
        document.getElementById(`popup-confirm`).onclick = function() { window.location.href = link; };
        document.getElementById(`pop-up`).hidden = false;
    }
</script>

<?php
    use MyApp\ErrorHandler;
    if (ErrorHandler::errorsPresent()) {
        echo "<div id='errors' class='position-absolute top-0 start-0 w-100 h-100 z-3'>";
        echo "<div class='bg-white p-3 m-3 border border-3 border-danger rounded w-50 text-center mx-auto'>";
        ErrorHandler::printErrors();
        echo "<p class='btn btn-danger mb-0' onClick='document.getElementById(`errors`).style.display = `none`;'>sluit</p></div>";
        echo "</div>";
    }
    if (ErrorHandler::successPresent()) {
        echo "<div id='successes' class='position-absolute top-0 start-0 w-100 h-100 z-3'>";
        echo "<div class='bg-white p-3 m-3 border border-3 border-success rounded w-50 text-center mx-auto'>";
        ErrorHandler::printSuccess();
        echo "<p class='btn btn-success mb-0' onClick='document.getElementById(`successes`).style.display = `none`;'>sluit</p></div>";
        echo "</div>";
    }
?>

<div id='pop-up' hidden class='position-absolute top-0 start-0 w-100 h-100 z-3'>
    <div class='bg-white p-3 m-3 border border-3 border-black rounded w-50 text-center mx-auto'>
        <p id="popup-message">...</p>
        <span>
            <p id='popup-confirm' class='btn btn-success mb-0' onClick=''>Confirm</p>
            <p class='btn btn-danger mb-0' onClick='document.getElementById(`pop-up`).hidden = true;'>Cancel</p>
        </span>
    </div>
</div>