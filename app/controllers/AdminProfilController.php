<?php
class AdminProfilController
{
    private $adminModel;

    public function showAdminProfil()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = "you are not allowed to acceed";

            header("Location:index.php?action=loginShow");
            exit();
        }
        $nbrReservations = $this->getAllReservations();
        $revenue = $this->getRevenue();
        $availableVehicles = $this->getAvailableVehicles();
       
        include '/wamp64/www/LocationVoitures/app/views/adminDashboard.php';
    }
    
    public function getAllReservations()
    {
        $this->adminModel = new AdminModel();

        $allResevations = $this->adminModel->getReservationByCompany($_SESSION['user']->company_id);

        if (!$allResevations) {
            $allResevations=0;
        }
        return $allResevations;
    }

    public function getRevenue()
    {
        $this->adminModel = new AdminModel();

        $Revenue = $this->adminModel->getCompanyRevenue($_SESSION['user']->company_id);

        if (!$Revenue) {
            $Revenue=0.0;
        }
        return $Revenue;
    }

    public function getAvailableVehicles()
    {
        $this->adminModel = new AdminModel();

        $availableVehicles = $this->adminModel->getAvailableVehicles($_SESSION['user']->company_id);
    
        if (!$availableVehicles) {
            $availableVehicles=0;
        }
        return $availableVehicles;
    }
}