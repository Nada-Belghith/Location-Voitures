<?php

require_once "/wamp64/www/LocationVoitures/app/models/UserModel.php";
require_once "/wamp64/www/LocationVoitures/app/models/AdminModel.php";
require_once "/wamp64/www/LocationVoitures/app/controllers/CompanyController.php";
class AuthController {
    private $userModel;
    private $adminModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->adminModel = new AdminModel();
    }

    public function showLogin() {
        include '/wamp64/www/LocationVoitures/app/views/loginView.php';
    }

    public function showSignup() {
        include '/wamp64/www/LocationVoitures/app/views/signUpView.php';
    }

    public function login() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php?action=userProfile");
            exit();
        }
      
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'];
            if ($role == 'admin') {
                $user = $this->adminModel->getAdminByEmail($username);
            } else {
                $user = $this->userModel->getUserByEmail($username);
            }
            if ($user && $user->password == $password) {
                $_SESSION['user'] = $user;
                $_SESSION['role'] = $role;

                if (isset($_POST['remember_me'])) {
                    $domain = ($_SERVER['HTTP_HOST'] != 'localhost') ? $_SERVER['HTTP_HOST'] : false;
                    setcookie("username", $username, time() + 120, '/', $domain, false, true);
                    setcookie("password", $password, time() + 120, '/', $domain, false, true);
                    setcookie("remember_me", '1', time() + 120, '/', $domain, false, true);
                }

                if ($role == 'admin') {
                    header("Location: index.php?action=adminProfile");
                } else {
                    header("Location: index.php?action=userProfile");
                }
                exit();
            } else {
                $_SESSION['error']="username,password or role are invalid ";
                header("Location: index.php?action=loginShow");
                exit();
            }
        }
    }

    public function signup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            var_dump($_POST);   
            $role = $_POST['role'];
            $name = $_POST['name'];
            $username = $_POST['username'];
            $password = $_POST['password'];
        
            if ($role == 'admin') {
                $companyName = $_POST['companyname'];
                $adminModel = new AdminModel();
                $existingAdmin = $adminModel->getAdminByEmail($username);
    
                if ($existingAdmin) {
                    $_SESSION['error'] = "Admin already exists.";
                    header('Location: index.php?action=signUpShow');
                    exit;
                }
    
                $companyController = new CompanyController();
                $existingCompany = $companyController->getCompanyByName($companyName);
                if ($existingCompany) {
                    $companyId =  $existingCompany->ID;
                } else {
                    $companyId = $companyController->createCompany($companyName);}
    
                if ($companyId) {
                    $isCreated = $adminModel->createAdmin($name, $username, $password, $companyId);
    
                    if ($isCreated) {
                        $_SESSION['success'] = "Admin and company successfully created!";
                        header('Location: index.php?action=loginShow');
                        exit;
                    } else {
                        $_SESSION['error'] = "Failed to create admin.";
                        header('Location: index.php?action=signUpShow');
                    }
                } else {
                    $_SESSION['error'] = "Failed to create company.";
                }
            } elseif ($role == 'client') {
                $userModel = new UserModel();
                $existingUser = $userModel->getUserByEmail($username);
    
                if ($existingUser) {
                    $_SESSION['error'] = "User already exists.";
                    header('Location: index.php?action=signUpShow');
                    exit;
                }
    
                $isCreated = $userModel->createUser($name, $username, $password);
    
                if ($isCreated) {
                    $_SESSION['success'] = "User successfully created!";
                    header('Location: index.php?action=loginShow');
                    exit;
                } else {
                    $_SESSION['error'] = "Failed to create user.";
                }
            } else {
                $_SESSION['error'] = "Invalid role selected.";
            }
        }
    
        header('Location: index.php?action=signUpShow');
        exit;
    }
    
    public function logout() { 
    session_start();
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['success'] = "You have successfully logged out.";
    header("Location: index.php?action=loginShow");
    exit();
    }
}
?>
