<?php include '/wamp64/www/LocationVoitures/inc/header.php'; ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
<style>
    body {
        background-color:rgb(99, 101, 103);
        color: #ffffff;
    }
    .table-responsive {
        background-color: #ffffff;
        color: #000000;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4"><br><br><br><br><br>
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Vehicles Management</h1>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addCarModal">
                    Add New Vehicle
                </button>
                <script>
                document.querySelectorAll('.edit-car').forEach(button => {
                    button.addEventListener('click', function() {
                        const carId = this.getAttribute('data-id');
                        fetch(`index.php?action=getCar&id=${carId}`)
                            .then(response => response.json())
                            .then(data => {
                                document.getElementById('editCarId').value = data.ID;
                                document.getElementById('editCarBrand').value = data.brand;
                                document.getElementById('editCarModel').value = data.model;
                                document.getElementById('editCarYear').value = data.year;
                                document.getElementById('editCarPrice').value = data.price;
                                document.getElementById('editCarImage').value = data.image;
                                $('#editCarModal').modal('show');
                            });
                    });
                });
            </script>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Year</th>
                            <th>Price/Day</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cars as $car): ?>
                        <tr>
                            <td><?= htmlspecialchars($car->brand) ?></td>
                            <td><?= htmlspecialchars($car->model) ?></td>
                            <td><?= htmlspecialchars($car->year) ?></td>
                            <td><?= htmlspecialchars($car->price) ?>€</td>
                            <td>
                                <a href="index.php?action=editCar&id=<?= $car->ID ?>" class="btn btn-sm btn-warning edit-car" data-id="<?= $car->ID ?>">
                                <i class="fa fa-edit" style="color:rgb(220, 187, 53); font-size: 18px;"></i>
                                </a>
                                <a href="index.php?action=deleteCar&id=<?= $car->ID ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fa fa-trash" style="color: #dc3545; font-size: 18px;"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

