<?php
require_once "/wamp64/www/LocationVoitures/app/models/CarModel.php";
require_once "/wamp64/www/LocationVoitures/app/models/RentModel.php";

class RentController
{
    protected $rentModel;

    public function __construct()
    {
        $this->rentModel = new RentModel();
    }
    
    public function showCarDetails()
    {
        $carId = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($carId <= 0) {
            header('Location: index.php?action=filterCars');
            exit;
        }

        $reservations = $this->getReservationsCar($carId);
        if (!$reservations) {
            $_SESSION['info'] = "No reservations found for this car.";
        }
        
        $carModel = new CarModel();
        $car = $carModel->getCarById($carId);

        if (!$car) {
            header('Location: index.php?action=filterCars');
            exit;
        }
        
        require '/wamp64/www/LocationVoitures/app/views/rentCarView.php';
    }

    public function createRent()
    {
        if (!isset($_SESSION['user'])) {
            require '/wamp64/www/LocationVoitures/app/views/userProfil.php';
            exit;
        }

        $carId = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = $_SESSION['user']->ID;
            $car_id = $carId;
            $rental_date = $_POST['rental_date'];
            $due_date = $_POST['due_date'];
            $total_price = $_POST['total_price'];

            $rentModel = new RentModel();
            if ($rentModel->insertRent($user_id, $car_id, $rental_date, $due_date, $total_price)) {
                $_SESSION['success'] = "Car rented successfully";
                header('Location: index.php?action=showCar&id=' . $carId);
                exit;
            } else {
                $_SESSION['error'] = "Error while renting the car";
                header('Location: index.php?action=showCarDetails&id=' . $carId);
                exit;
            }
        }
    }

    public function checkAvailability($userId, $carId, $rentalDate, $dueDate)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['rental_date']) || empty($_POST['due_date'])) {
                $_SESSION['error'] = "Please select both rental and due dates";
                header('Location: index.php?action=showCar&id=' . $carId);
                exit;
            }
        }
        $rentModel = new RentModel();

        $isRented = $rentModel->isDateRented($carId, $rentalDate, $dueDate);

        if ($isRented) {
            $_SESSION['error'] = "Car is already rented for the selected dates";
            header('Location: index.php?action=showCar&id=' . $carId);
            exit;
        }

        $this->createRent();
    }

    public function getReservations($userId)
    {
        $userReservations = $this->rentModel->getReservationsByUserId($userId);
        return $userReservations;
    }

    public function getReservationsCar($carId)
    {
        $carReservations = $this->rentModel->getReservationsByCarId($carId);
        return $carReservations;
    }

    public function removeReservation()
    {
        $rentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rentModel = new RentModel();
            if ($rentModel->deleteReservation($rentId)) {
                $_SESSION['success1'] = "Reservation successfully removed";
                header('Location: index.php?action=userProfile');
                exit;
            } else {
                $_SESSION['error1'] = "Error while removing the reservation";
                header('Location: index.php?action=userProfile');
                exit;
            }
        }
    }
}
