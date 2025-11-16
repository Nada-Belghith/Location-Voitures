<?php
require_once "/wamp64/www/LocationVoitures/app/models/CarModel.php";

class CarController
{
    protected $carModel;
    private $adminModel;

    public function __construct()
    {
        $this->carModel = new CarModel();
        $this->adminModel = new AdminModel();
    }
   
    public function showCarsCompanyList(){
        $carController = new CarController();
        $carController->getCompanyCars();
    }

    public function getCarsById($id)
    {
        $car = $this->carModel->getCarById($id);
        if (!$car) {
            $_SESSION['error'] = "No car found.";
        }
    }

    public function showCarsList()
    {
        $cars = $this->carModel->getAllCars();
        if (!$cars) {
            $_SESSION['error'] = "No cars found.";
        }
        require '/wamp64/www/LocationVoitures/app/views/carListView.php';
    }

    public function filterCars()
    {
        if (isset($_POST['reset'])) {
            unset($_SESSION['filters2']);
        }
        if (isset($_POST['allCars'])) {
            unset($_SESSION['filters1']);
            $cars = $this->carModel->getAllCars();
        }
        if (isset($_POST['filterCars']) && empty($_POST['company_id'])) {
            $_SESSION['error'] = "Please select a company.";
            header("Location: index.php?action=userProfile");
            exit();
        }

        if (!isset($_SESSION['filters1'])) {
            $_SESSION['filters1'] = [];
        }
        if (!isset($_SESSION['filters2'])) {
            $_SESSION['filters2'] = [];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['company_id'])) {
                $_SESSION['filters1']['company_id'] = $_POST['company_id'];
            }
            if (isset($_POST['price_range'])) {
                $_SESSION['filters1']['price_range'] = $_POST['price_range'];
            }
            if (isset($_POST['car_Model'])) {
                $_SESSION['filters2']['model'] = $_POST['car_Model'];
            }
            if (isset($_POST['car_Brand'])) {
                $_SESSION['filters2']['brand'] = $_POST['car_Brand'];
            }
            if (isset($_POST['car_Mileage'])) {
                $_SESSION['filters2']['mileage'] = $_POST['car_Mileage'];
            }
            if (isset($_POST['car_Year'])) {
                $_SESSION['filters2']['year'] = $_POST['car_Year'];
            }
            if (isset($_POST['car_Color'])) {
                $_SESSION['filters2']['color'] = $_POST['car_Color'];
            }
            if (isset($_POST['car_Name'])) {
                $_SESSION['filters2']['name'] = $_POST['car_Name'];
            }
            if (isset($_POST['sort_price'])) {
                $_SESSION['filters2']['sort_price'] = $_POST['sort_price'];
            }
        }

        $filters = array_merge($_SESSION['filters1'], $_SESSION['filters2']);
        unset($_SESSION['filters2']);
        $cars = $this->carModel->getFilteredCars($filters);

        if (empty($filters) || empty($cars)) {
            $cars = $this->carModel->getAllCars();
        }

        $allCars = $this->carModel->getAllCars();

        if (!$allCars) {
            $_SESSION['error'] = "No cars found.";
        }

        require "/wamp64/www/LocationVoitures/app/views/carListView.php";
    }

    public function getCompanyCars() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=loginShow");
            exit();
        }
        $cars = $this->carModel->getCarsByCompany($_SESSION['user']->company_id);
        if (!$cars) {
            $_SESSION['error'] = "No cars found.";
        }
        include '/wamp64/www/LocationVoitures/app/views/carsCrud/readCars.php';
    }
}
