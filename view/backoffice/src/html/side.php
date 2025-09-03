<!-- Sidebar navigation-->
<nav class="sidebar-nav scroll-sidebar" data-simplebar="">
    <ul id="sidebarnav">
        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Home</span>
        </li>
        <?php
        if ($_SESSION['type'] == "admin") {
            echo ('<li class="sidebar-item">
            <a class="sidebar-link" href="./users.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Liste utilisateur</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="./adduser.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Ajouter utilisateur</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="./Sujets.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Liste Sujet</span>
            </a>
        </li>');
        } else {
            echo ('
        <li class="sidebar-item">
            <a class="sidebar-link" href="./Sujets.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Liste Sujet</span>
            </a>
        </li>');
        }

        ?>
        <li class="sidebar-item">
            <a class="sidebar-link" href="./addsujets.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Ajouter sujet</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="./login.php" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Se deconnecter</span>
            </a>
        </li>
    </ul>
</nav>
<!-- End Sidebar navigation -->