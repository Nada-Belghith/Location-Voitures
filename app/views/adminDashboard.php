<?php
include '/wamp64/www/LocationVoitures/inc/header.php'
?>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark sidebar vh-100 overflow-auto">
            <div class="sidebar-sticky">
            <ul class="nav flex-column">
                <br><br><br><br>
                <li class="nav-item">
                <a class="nav-link active text-white" href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="index.php?action=showCarsList"><i class="fas fa-car"></i> Vehicles</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="reservations"><i class="fas fa-calendar-check"></i> Reservations</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="clients"><i class="fas fa-users"></i> Clients</a>
                </li>
            </ul>
            </div>
        </nav>
        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4 vh-100 overflow-auto" style="background-color:rgb(74, 74, 80);"><br><br><br>
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 style="color:rgb(254, 254, 255);">Dashboard</h1>
            </div>
            <div class="row justify-content-center">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($nbrReservations) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Monthly Revenue</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($revenue) ?> €</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Available Vehicles</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($availableVehicles) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-car fa-2x text-gray-300"></i>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </main>
    </div>
</div>
