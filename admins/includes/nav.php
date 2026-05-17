<!-- ==================> WARNNING <================== -->
    <!-- This is File sideBar -->

<?php 
    session_start();
    if (!isset($_SESSION["login"])) {
        header("location: index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>First Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper" style="margin-top: 4.5rem">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">First Dashboard</div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item <?php if($targetPage == 'dashboard.php') echo 'active'; ?>">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Addons
            </div>

            <!-- Pages -->
            <li class="nav-item <?php if(in_array($targetPage, ['register.php','forgot-password.php','404.php','blank.php'])) echo 'active'; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Pages</span>
                </a>

                <div id="collapsePages" class="collapse <?php if(in_array($targetPage, ['register.php','forgot-password.php','404.php','blank.php'])) echo 'show'; ?>">
                    <div class="bg-white py-2 collapse-inner rounded">

                        <h6 class="collapse-header">Login Screens:</h6>

                        <a class="collapse-item <?php if($targetPage == 'register.php') echo 'active'; ?>" href="register.php">Register</a>
                        <a class="collapse-item <?php if($targetPage == 'forgot-password.php') echo 'active'; ?>" href="forgot-password.php">Forgot Password</a>

                        <div class="collapse-divider"></div>

                        <h6 class="collapse-header">Other Pages:</h6>

                        <a class="collapse-item <?php if($targetPage == '404.php') echo 'active'; ?>" href="404.php">404 Page</a>
                        <a class="collapse-item <?php if($targetPage == 'blank.php') echo 'active'; ?>" href="blank.php">Blank Page</a>

                    </div>
                </div>
            </li>

            <!-- Charts -->
            <li class="nav-item <?php if($targetPage == 'charts.php') echo 'active'; ?>">
                <a class="nav-link" href="charts.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Charts</span>
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item <?php if($targetPage == 'tables.php') echo 'active'; ?>">
                <a class="nav-link" href="tables.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Products</span>
                </a>
            </li>

            <!-- Employees -->
            <li class="nav-item <?php if($targetPage == 'employees.php') echo 'active'; ?>">
                <a class="nav-link" href="employees.php">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Employees</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <!-- Toggle -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- <div class="sidebar-card d-none d-lg-flex">
            <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
            <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
            <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
        </div> -->
        <!-- End of Sidebar -->