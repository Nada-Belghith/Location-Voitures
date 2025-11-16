<?php
class UserProfilController
{

    public function showUserProfil()
    {

        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = "you are not allowed to acceed";

            header("Location:index.php?action=loginShow");
            exit();
        }
        $companyController = new CompanyController();
       
        $companyController->showCompanyList();  
    }
}
