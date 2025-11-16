<?php
require_once "/wamp64/www/LocationVoitures/app/models/CompanyModel.php";

class CompanyController
{
    private $companyModel;

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
    }

    public function createCompany($name)
    {
        return $this->companyModel->createCompany($name);
    }
    
    public function getCompanyByName($name)
    {
        return $this->companyModel->getCompanyByName($name);
    }
    
    public function showCompanyList()
    {
        $companies = $this->companyModel->getAllCompanies();
        if (!$companies) {
            $_SESSION['error'] = "No companies found.";
        }
        $rentController = new RentController();
        $userReservations = $rentController->getReservations($_SESSION['user']->ID);
        require '/wamp64/www/LocationVoitures/app/views/userProfil.php';
    }
}
