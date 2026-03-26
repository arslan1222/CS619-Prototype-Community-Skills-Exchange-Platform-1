<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    .bg-green {
        background-color: #054113;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-green">
    <div class="container">
        <a class="navbar-brand" href="#">
            Skills Exchange
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- ================= ADMIN ================= -->
                    <?php if ($_SESSION['role'] === 'admin'): ?>

                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" 
                               href="/community-skills-exchange/admin/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/community-skills-exchange/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>

                    <!-- ================= NORMAL USER ================= -->
                    <?php else: ?>

                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" 
                               href="/community-skills-exchange/index.php">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'skills.php' ? 'active' : ''; ?>" 
                               href="/community-skills-exchange/skills.php">Browse Skills</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" 
                               href="/community-skills-exchange/user/dashboard.php">
                                <i class="fas fa-user"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/community-skills-exchange/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>

                    <?php endif; ?>

                <!-- ================= GUEST ================= -->
                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'login.php' ? 'active' : ''; ?>" 
                           href="/community-skills-exchange/login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'register.php' ? 'active' : ''; ?>" 
                           href="/community-skills-exchange/register.php">Register</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>