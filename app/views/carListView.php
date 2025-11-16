<?php
include '/wamp64/www/LocationVoitures/inc/header.php'
?>
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="/inc/css/bootstrap.min1.css" type="text/css">
<link rel="stylesheet" href="/inc/css/font-awesome.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/elegant-icons.css" type="text/css">
<link rel="stylesheet" href="/inc/css/nice-select.css" type="text/css">
<link rel="stylesheet" href="/inc/css/magnific-popup.css" type="text/css">
<link rel="stylesheet" href="/inc/css/jquery-ui.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/owl.carousel.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/slicknav.min.css" type="text/css">
<link rel="stylesheet" href="/inc/css/style.css" type="text/css">

<div class="breadcrumb-option set-bg" data-setbg="/assets/img/breadcrumb-bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Car Listing</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="car spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="car__sidebar">
                    <div class="car__search">
                        <h5>Car Search</h5>
                        <form action="index.php?action=filterCars" method="post">
                            <input type="text" name=car_Name placeholder="Search...">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                    <div class="car__filter">
                        <h5>Car Filter</h5>
                        <form action="index.php?action=filterCars" method="POST">
                            <select name=car_Brand>
                                <option value="" disabled selected>Brand</option>
                                <?php
                                $uniqueBrands = [];
                                foreach ($allCars as $car):
                                    $uniqueBrands[$car->brand] = $car->brand;
                                endforeach;
                                foreach ($uniqueBrands as $brand): ?>
                                    <option value="<?= htmlspecialchars($brand) ?>"><?= htmlspecialchars($brand) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name=car_Model>
                                <option value="" disabled selected>Model</option>
                                <?php
                                $uniqueModels = [];
                                foreach ($allCars as $car):
                                    $uniqueModels[$car->model] = $car->model;
                                endforeach;
                                foreach ($uniqueModels as $model): ?>
                                    <option value="<?= htmlspecialchars($model) ?>"><?= htmlspecialchars($model) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name=car_Mileage>
                                <option value="" disabled selected>Mileage</option>
                                <?php
                                $uniqueMileage = [];
                                foreach ($allCars as $car):
                                    $uniqueMileage[$car->mileage] = $car->mileage;
                                endforeach;
                                foreach ($uniqueMileage as $mileage): ?>
                                    <option value="<?= htmlspecialchars($mileage) ?>"><?= htmlspecialchars($mileage) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name=car_Year>
                                <option value="" disabled selected>Year</option>
                                <?php
                                $uniqueYears = [];
                                foreach ($allCars as $car):
                                    $uniqueYears[$car->year] = $car->year;
                                endforeach;
                                foreach ($uniqueYears as $year): ?>
                                    <option value="<?= htmlspecialchars($year) ?>"><?= htmlspecialchars($year) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select name=car_Color>
                                <option value="" disabled selected>Color</option>
                                <?php
                                $uniqueColors = [];
                                foreach ($allCars as $car):
                                    $uniqueColors[$car->color] = $car->color;
                                endforeach;
                                foreach ($uniqueColors as $Color): ?>
                                    <option value="<?= htmlspecialchars($Color) ?>"><?= htmlspecialchars($Color) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="filter-price">
                                <p>Price:</p>
                                <div class="price-range-wrap">
                                    <div class="filter-price-range"></div>
                                    <div class="range-slider">
                                        <div class="price-input">
                                            <input type="text" id="filterAmount" name=price_range>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <ul>
                                    <button type="submit" class="site-btn">APPLY FIlter</button>
                                </ul><br>
                                <ul>
                                    <button type="submit" class="site-btn" name=reset>RESET FILTER</button>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="car__filter__option">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <h6>Sort By</h6>
                                <form action="index.php?action=filterCars" method="POST" id="sortForm">
                                    <select name="sort_price" onchange="this.form.submit()">
                                        <option value="desc" <?php echo isset($_POST['sort_price']) && $_POST['sort_price'] === 'desc' ? 'selected' : ''; ?>>
                                            Price: Highest First
                                        </option>
                                        <option value="asc" <?php echo isset($_POST['sort_price']) && $_POST['sort_price'] === 'asc' ? 'selected' : ''; ?>>
                                            Price: Lowest First
                                        </option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php foreach ($cars as $car):
                        $image_path = "/assets/img/cars/$car->image" ?>
                        <div class="col-lg-4 col-md-4">
                            <div class="car__item">
                                <div class="car__item__pic">
                                    <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($car->name); ?>">
                                </div>
                                <div class="car__item__text">
                                    <div class="car__item__text__inner">
                                        <div class="label-date"><?php echo $car->year; ?></div>
                                        <h5><a href="#"><?php echo htmlspecialchars($car->name); ?></a></h5>
                                        <ul>
                                            <li><span><?php echo number_format($car->mileage); ?></span> mi</li>
                                            <li>Company:<span><?php echo htmlspecialchars($car->company_name); ?></span></li>
                                        </ul>
                                    </div>
                                    <div class="car__item__price">
                                        <a href="index.php?action=showCar&id=<?= $car->ID ?>" class="car-option">For Rent</a>
                                        <h6>$<?php echo number_format($car->price); ?><span>/Day</span></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
</section>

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

</body>
</html>