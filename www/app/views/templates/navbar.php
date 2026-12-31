<nav class="p-2 navbar navbar-expand-md bg-dark " id="navbar" data-bs-theme="dark">
        <a class="navbar-brand" href="/home"><?php echo $title; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" role="button" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav w-100">
            <li class="nav-item">
                <a class="nav-link" href="/home">Home</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLinkGame" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Spellen
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLinkGame">
                <a class="dropdown-item" href="/maze-nav">Doolhof</a>
                <a class="dropdown-item" href="/memory-nav">(Meme)ory</a>
                </div>
            </li>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/buzzer/sessions">Buzzer</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/counters">Counters</a>
            </li>
            <li class="nav-item">
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLinkInfo" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Informatie
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLinkInfo">
                <a class="dropdown-item" href="/server">Server</a>
                <a class="dropdown-item" href="/size">Grootte</a>
                </div>
            </li>
            <?php
            if (isset($_SESSION['user'])) {
             echo '<li class="nav-item">
                <a class="nav-link" href="/feedback">Feedback</a>
            </li>';
            }
            if (isset($_SESSION['user']) && $_SESSION['user']->role == 5) {
                echo '<li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLinkMaze" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Admin
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLinkMaze">
                <a class="dropdown-item" href="/admin/users">users</a>
                </div>
                </li>';
            }
            ?>
            <div class="w-100">
                <li class="user-nav nav-item dropdown float-md-end">
                    <?php
                    if (isset($_SESSION['user'])) {
                        echo '<a class="nav-link dropdown-toggle float-md-end" href="#" id="navbarDropdownMenuLinkUser" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                ' . $_SESSION['user']->username . '
                                </a>
                                <div class="dropdown-menu " aria-labelledby="navbarDropdownMenuLinkUser">
                                <a class="dropdown-item" href="/user">Profiel</a>
                                <a class="dropdown-item" href="?' . $_SERVER["QUERY_STRING"] . '&logout=1">Log uit</a>
                            </div>';
                    } else {
                        echo "<a class='nav-link float-md-end' href='/login'>Login</a>";
                    }
                    ?>
                </li>
            </div>
            </ul>
        </div>
</nav>