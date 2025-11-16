<?php
session_start();
require_once "app/models/Database.php";
require_once 'app/controllers/HomeController.php';
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/UserProfilController.php';
require_once 'app/controllers/AdminProfilController.php';
require_once 'app/controllers/CompanyController.php';
require_once 'app/controllers/CarController.php';
require_once 'app/controllers/RentController.php';
require_once 'app/models/UserModel.php';

$pdo = Database::getInstance()->getConnection();

$userModel = new UserModel($pdo);
$homeController = new HomeController();
$authController = new AuthController();
$userProfileController = new UserProfilController();
$adminProfileController = new AdminProfilController();
$companyController = new CompanyController();
$carController = new CarController();
$rentController = new RentController();

$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'home':
        $homeController->showHome();
        break;
    case 'loginShow':
        $authController->showLogin();
        break;
    case 'login':
        $authController->login();
        break;
    case 'signUpShow':
        $authController->showSignup();
        break;
    case 'signup':
        $authController->signup();
        break;
    case 'userProfile':
        $userProfileController->showUserProfil();
        break;
    case 'adminProfile':
        $adminProfileController->showAdminProfil();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'filterCars':
        $carController->filterCars();
        break;
    case 'showCar':
        $rentController->showCarDetails();
        break;
    case 'rentCar':
        $rentController->createRent();
        break;
    case 'checkAvailability':
        $rentController->checkAvailability($_SESSION['user']->ID, $_GET['id'], $_POST['rental_date'], $_POST['due_date']);
        break;
    case 'deleteRent':
        $rentController->removeReservation();
        break;
    case 'showCarsList':
        $carController->showCarsCompanyList();
        break;
    default:
        http_response_code(404);
        echo "404 - Page not found";
        break;
}
