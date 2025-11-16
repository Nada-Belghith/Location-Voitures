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
</head>

<div class="breadcrumb-option set-bg" data-setbg="/assets/img/breadcrumb-bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2><?= htmlspecialchars($car->name) ?></h2>
                    <div class="breadcrumb__links">
                        <a href="index.php?action=filterCars">Car Listing</a>
                        <span><?= htmlspecialchars($car->name) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="car-details spad">

    <div class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-9">
                <div class="car__details__pic">
                    <div class="car__details__pic__large">
                        <img src="/assets/img/cars/<?= htmlspecialchars($car->image) ?>" alt="<?= htmlspecialchars($car->name) ?>">
                    </div>
                    <?php
                    $imagePath = $car->image; // Exemple : "cd-2.jpg"
                    $imageInfo = pathinfo($imagePath);
                    ?>

                    <div class="car-thumbs">
                        <div class="car-thumbs-track car__thumb__slider owl-carousel">
                            <?php
                            for ($i = 1; $i <= 5; $i++):
                                // Construire le nom de chaque image
                                $newImageName = $imageInfo['filename'] . $i . '.' . $imageInfo['extension'];
                            ?>
                                <div class="ct" data-imgbigurl="/assets/img/cars/<?= htmlspecialchars($newImageName) ?>">
                                    <img src="/assets/img/cars/<?= htmlspecialchars($newImageName) ?>" alt="<?= htmlspecialchars($car->name) . $i ?>">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                </div>

            </div>
            <div class="col-lg-3">
                <div class="car__details__sidebar">
                    <div class="car__details__sidebar__model">
                        <ul>
                            <li>company <span><?php echo htmlspecialchars($car->company_name); ?></span></li>
                            <li>description <span style="white-space: pre-wrap; word-wrap: break-word; max-width: 100%; display: block;"><?php echo nl2br(htmlspecialchars($car->description)); ?></span></li>
                        </ul>
                        <?php if (isset($_GET['error']) && $_GET['error'] === 'rented'): ?>
                            <div class="alert alert-danger">
                                The selected dates are already rented. Please choose another period.
                            </div>
                        <?php endif; ?>

                        <div class="car__details__sidebar__date">
                            <label for="rental-date">Choose Rental Date:</label>
                            <input type="date" id="rental-date" name="rental-date" class="form-control" onchange="calculatePeriod()">
                        </div>
                        <div class="car__details__sidebar__date">
                            <label for="due-date">Choose Due Date:</label>
                            <input type="date" id="due-date" name="due-date" class="form-control" onchange="calculatePeriod()">
                        </div>
                    </div>
                    <div class="car__details__sidebar__payment">
                        <ul>
                            <li>Price<span>$<?php echo htmlspecialchars($car->price); ?>/Day </span></li>
                            <li>Rental Period<span id="rental-period">0</span></li>
                            <li>Total Price <span id="total-price">$0</span></li>
                        </ul>
                        <form action="index.php?action=checkAvailability&id=<?= $car->ID ?>" method="POST">
                            <input type="hidden" name="rental_date" id="rental_date_hidden">
                            <input type="hidden" name="due_date" id="due_date_hidden">
                            <input type="hidden" name="total_price" id="total_price_hidden">
                            <button type="submit" class="site-btn"> Rent car</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (!isset($_SESSION['info'])) { ?>
        <div class="car__details__reservation" style="text-align: center;">
            <h2 class="active" style="text-decoration: underline; ">Car Reservations</h2><br>
            <table class="table table-bordered" style="text-align: center; margin: 0 auto; width: 50%; color: black;">
                <thead>
                    <tr style="background-color: burlywood;">
                        <th style="text-align: center; background-color: lightgrey;">From</th>
                        <th style="text-align: center; background-color: lightgrey;">To</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td style="text-align: center;"><?= htmlspecialchars($reservation->rental_date) ?></td>
                            <td style="text-align: center;"><?= htmlspecialchars($reservation->due_date) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="alert alert-info" style="max-width: 50%; margin: 0 auto;">
            <?php
            echo $_SESSION['info'];
            unset($_SESSION['info']);
            ?>
        </div>
    <?php } ?>
</section>

<?php
include '/wamp64/www/LocationVoitures/inc/footer.php'
?>

<script src="/inc/js/jquery-3.3.1.min.js"></script>
<script src="/inc/js/bootstrap.min1.js"></script>
<script src="/inc/js/jquery.nice-select.min.js"></script>
<script src="/inc/js/jquery-ui.min.js"></script>
<script src="/inc/js/jquery.magnific-popup.min.js"></script>
<script src="/inc/js/mixitup.min.js"></script>
<script src="/inc/js/jquery.slicknav.js"></script>
<script src="/inc/js/owl.carousel.min.js"></script>
<script src="/inc/js/main1.js"></script>

<script>
    function calculatePeriod() {
        const rentalDate = new Date(document.getElementById('rental-date').value);
        const dueDate = new Date(document.getElementById('due-date').value);

        if (rentalDate && dueDate) {
            const diffTime = Math.abs(dueDate - rentalDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            document.getElementById('rental-period').textContent = diffDays + ' days';

            // Calculate total price
            const pricePerDay = <?php echo $car->price; ?>;
            const totalPrice = diffDays * pricePerDay;
            document.getElementById('total-price').textContent = '$' + totalPrice;

            // Set hidden input values
            document.getElementById('rental_date_hidden').value = document.getElementById('rental-date').value;
            document.getElementById('due_date_hidden').value = document.getElementById('due-date').value;
            document.getElementById('total_price_hidden').value = totalPrice;
        }
    }

    const today = new Date().toISOString().split('T')[0];
    document.getElementById('rental-date').setAttribute('min', today);

    document.getElementById('rental-date').addEventListener('change', function() {
        document.getElementById('due-date').setAttribute('min', this.value);
    });
</script>
</body>

</html>