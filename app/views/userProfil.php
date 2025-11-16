<?php
include '/wamp64/www/LocationVoitures/inc/header.php'
?>
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" href="/inc/css/bootstrap.min1.css" type="text/css">
<link rel="stylesheet" href="/inc/css/font-awesome.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/elegant-icons.css" type="text/css">
<link rel="stylesheet" href="/inc/css/nice-select.css" type="text/css">
<link rel="stylesheet" href="/inc/css/magnific-popup.css" type="text/css">
<link rel="stylesheet" href="/inc/css/jquery-ui.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/owl.carousel.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/slicknav.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/style.css" type="text/css">

<main>
    <section class="" style=" background-image: url('/assets/img/hero-bg.jpg')">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="hero__text">
                        <div class="hero__text__title">
                            <h2>RENT YOUR DREAM CAR</h2>
                        </div>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <?php if (isset($_SESSION['error'])) {
                                    echo '<div class="alert alert-danger text-center" role="alert">';
                                    echo htmlspecialchars($_SESSION['error']);
                                    echo '</div>';
                                    unset($_SESSION['error']); // On supprime l'erreur après l'affichage
                                }

                                ?>
                               
                                <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">Car Rental</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <div class="hero__tab__form">
                                    <h2>Rent Your Dream Car</h2>
                                    <h6>Are you interested in a specific company?</h6>
                                    <form action="index.php?action=filterCars" method="post">
                                        <div class="select-list">
                                            <div class="select-list-item">
                                                <p>Select Company</p>
                                                <select name="company_id" class="form-control">
                                                    <option value="" disabled selected>Select Company</option>
                                                    <?php foreach ($companies as $company): ?>
                                                        <option value="<?= htmlspecialchars($company->id) ?>"><?= htmlspecialchars($company->name) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="car-price">
                                            <p>Price Range:</p>
                                            <div class="price-range-wrap">
                                                <div class="price-range"></div>
                                                <div class="range-slider">
                                                    <div class="price-input">
                                                        <input type="text" id="amount" name="price_range" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <ul class="list-unstyled">
                                            <li>
                                                <button type="submit" class="site-btn" name="filterCars">Search</button>
                                            </li>
                                        </ul>
                                        <ul class="list-unstyled">
                                            <li><br>
                                                <h6>Discover all the offers</h6>
                                                <button type="submit" class="site-btn" name="allCars">See All Cars</button>
                                            </li>
                                        </ul>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="car spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="filter__controls">
                        <li class="active">
                            <h2 class="active">Your Reservations</h2>
                        </li>
                    </ul>
                </div>
            </div>
            <?php if (isset($_SESSION['error1'])) {
                                    echo '<div class="alert alert-danger text-center" role="alert">';
                                    echo htmlspecialchars($_SESSION['error1']);
                                    echo '</div>';
                                    unset($_SESSION['error1']); // On supprime l'erreur après l'affichage
                                }

                                ?>
                                <?php if (isset($_SESSION['success1'])) {
                                    echo '<div class="alert alert-success text-center" role="alert">';
                                    echo htmlspecialchars($_SESSION['success1']);
                                    echo '</div>';
                                    unset($_SESSION['success1']); // On supprime l'erreur après l'affichage
                                }

                                ?>
            <div class="row car-filter">
                <?php if (isset($userReservations) && !empty($userReservations)): ?>
                    <?php foreach ($userReservations as $reservation): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mix">
                            <div class="car__item">
                                <img src="/assets/img/cars/<?= htmlspecialchars($reservation->car_image) ?>" alt="<?= htmlspecialchars($reservation->car_name) ?>">
                                <div class="car__item__text">
                                    <div class="car__item__text__inner">
                                        <h5><?= htmlspecialchars($reservation->car_name) ?></h5>
                                        <p>Company: <?= htmlspecialchars($reservation->company_name) ?></p>
                                        <ul>
                                            <li>From: <?= htmlspecialchars(date('d/m/Y', strtotime($reservation->rental_date))) ?></li>
                                            <li>To: <?= htmlspecialchars(date('d/m/Y', strtotime($reservation->due_date))) ?></li>
                                            <li>Total Price: $<?= htmlspecialchars($reservation->total_price) ?></li>
                                        </ul>
                                    </div>
                                    <div class="car__item__actions">
                                        <form action="index.php?action=deleteRent&id=<?= htmlspecialchars($reservation->ID) ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this reservation?');" style="display: inline;">
                                            <button type="submit" class="icon-button">
                                            <i class="fa fa-trash" style="color: #dc3545; font-size: 18px;"></i>

                                            </button>
                                        </form>
                                    </div>

                                </div>

                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center">You don't have any reservations yet.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <div>
        <?php
        include '/wamp64/www/LocationVoitures/inc/footer.php'
        ?>
    </div>

    <script src="/inc/js/jquery-3.3.1.min.js"></script>
    <script src="/inc/js/bootstrap.min1.js"></script>
    <script src="/inc/js/jquery.nice-select.min.js"></script>
    <script src="/inc/js/jquery-ui.min.js"></script>
    <script src="/inc/js/jquery.magnific-popup.min.js"></script>
    <script src="/inc/js/mixitup.min.js"></script>
    <script src="/inc/js/jquery.slicknav.js"></script>
    <script src="/inc/js/owl.carousel.min.js"></script>
    <script src="/inc/js/main1.js"></script>

</main>
</body>
</html>