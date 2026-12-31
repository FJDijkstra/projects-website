<div class="w-100 h-100 d-flex flex-column y-overflow-auto">
    <h1 class="text-center m-2">Leaderboard</h1>
    <div class="mx-auto w-75 bg-white border rounded-2 container text-center p-2 overflow-x-auto">
        <div class="leaderboard w-100">
            <div class="row">
                <div class="col-1 fw-bold align-content-center">Place</div>
                <div class="col-4 fw-bold align-content-center">Username</div>
                <a class="btn <? echo $order == 'highscore' ? 'btn-primary' : 'btn-secondary'; ?> col-2 m-1" href="/maze/leaderboard?order=highscore">Highscore</a>
                <a class="btn <? echo $order == 'completions' ? 'btn-primary' : 'btn-secondary'; ?> col-2 m-1 p-1"  href="/maze/leaderboard?order=completions">Voltooid</a>
                <a class="btn <? echo $order == 'biggest' ? 'btn-primary' : 'btn-secondary'; ?> col-2 m-1"  href="/maze/leaderboard?order=biggest">Grootste</a>
            </div>
            <div class="halfpage overflow-y-auto overflow-x-hidden">
            <?php
                if ($all_scores == []) {
                    echo "<div class='row h-100 align-content-center'><div class='text-muted col-12'>Nog niemand heeft een doolhof afgemaakt</div></div>";
                }
                $user_id = $user_score != NULL ? $user_score->user : -1;
                $position = 0;
                for ($key = 0; $key < count($all_scores); $key++) {
                    $score = $all_scores[$key];
                    $is_user = $score->user == $user_id;
                    echo "<div class='row'><div class='col-1 ". ($is_user ? "fw-bold" : "") . "'>". $key + 1 ."</div>";
                    if ($is_user) {
                        $position = $key + 1;
                        echo "<div class='col-4 fw-bold'>JIJ</div>";
                    } else {
                        echo "<div class='col-4 ". ($is_user ? " fw-bold" : "") . "'>$score->username</div>";
                    }
                    echo "<div class='col-2 m-1 ". ($is_user ? "fw-bold" : "") . "'>$score->highscore</div>";
                    echo "<div class='col-2 m-1 ". ($is_user ? "fw-bold" : "") . "'>$score->completions</div>";
                    echo "<div class='col-2 m-1 ". ($is_user ? "fw-bold" : "") . "'>$score->biggest</div></div>";
                }
                echo "</div><hr>";
                if (isset($_SESSION['user'])) {
                    if ($user_score == NULL) {
                        echo "<div class='row'><div class='col-2'>-</div><div class='col-3'>JIJ</div><div class='col-6'>Voltooi een doolhof om een score te krijgen</div>";
                    } else {
                        if ($position > 1){
                            $prev_score = $all_scores[$position - 2];
                            echo "<div class='row'><div class='col-1'>". $position - 1 ."</div>";
                            echo "<div class='col-4'>$prev_score->username</div>";
                            echo "<div class='col-2 m-1'>$prev_score->highscore</div>";
                            echo "<div class='col-2 m-1'>$prev_score->completions</div>";
                            echo "<div class='col-2 m-1'>$prev_score->biggest</div></div>";
                        }
                        $score = $all_scores[$position - 1];
                        echo "<div class='row'><div class='col-1 fw-bold'>". $position ."</div>";
                        echo "<div class='col-4 fw-bold'>JIJ</div>";
                        echo "<div class='col-2 m-1 fw-bold'>$score->highscore</div>";
                        echo "<div class='col-2 m-1 fw-bold'>$score->completions</div>";
                        echo "<div class='col-2 m-1 fw-bold'>$score->biggest</div></div>";
                        if (count($all_scores) > $position) {
                            $next_score = $all_scores[$position];
                            echo "<div class='row'><div class='col-1'>". $position + 1 ."</div>";
                            echo "<div class='col-4'>$next_score->username</div>";
                            echo "<div class='col-2 m-1'>$next_score->highscore</div>";
                            echo "<div class='col-2 m-1'>$next_score->completions</div>";
                            echo "<div class='col-2 m-1'>$next_score->biggest</div></div>";
                        }
                    }
                } else {
                    echo "<div class='row'><div class='col-12'>Log in om je scores te zien</div></div>";
                }
            ?>
            </div>
        </div>
    </div>
</div>