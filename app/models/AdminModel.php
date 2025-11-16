<?php
require_once "/wamp64/www/LocationVoitures/app/models/Database.php";
class AdminModel
{
    protected $pdo;
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAdminByEmail($email)
    {
        $req = "SELECT * FROM admins WHERE username = '$email'";
        $reponse = $this->pdo->query($req);
        $users = $reponse->fetch(PDO::FETCH_OBJ);
        return $users;
    }

    public function createAdmin($name, $username, $password, $companyId)
    {
        $req = "INSERT INTO admins (name,username, password,company_id) VALUES (:name,:username, :password,:company_id)";
        $reponse = $this->pdo->prepare($req);

        $result = $reponse->execute([
            ':name' => $name,
            ':username' => $username,
            ':password' => $password,
            ':company_id' => $companyId,
        ]);

        return $result;
    }

    public function getReservationByCompany($companyId)
    {
        $req = "SELECT  COUNT(*) as reservation_count 
                FROM rents r
                JOIN cars c ON c.ID = r.car_id 
                WHERE c.company_id = :companyId 
                GROUP BY c.company_id";
        $reponse = $this->pdo->prepare($req);
        $reponse->execute([':companyId' => $companyId]);
        $result = $reponse->fetch(PDO::FETCH_OBJ);
        return $result ? (int)$result->reservation_count : 0;
    }

    public function getCompanyRevenue($companyId)
    {
        $req = "SELECT SUM(total_price) as total_revenue 
                FROM rents r
                JOIN cars c ON c.ID = r.car_id 
                WHERE c.company_id = :companyId";
        $reponse = $this->pdo->prepare($req);
        $reponse->execute([':companyId' => $companyId]);
        $result = $reponse->fetch(PDO::FETCH_OBJ);
        return $result ? (float)$result->total_revenue : 0.0;
    }

    public function getAvailableVehicles($companyId)
    {
        $req = "SELECT COUNT(*) as available_vehicles 
                FROM cars 
                WHERE company_id = :companyId";
        $reponse = $this->pdo->prepare($req);
        $reponse->execute([':companyId' => $companyId]);
        $result = $reponse->fetch(PDO::FETCH_OBJ);
        return $result ? (int)$result->available_vehicles : 0;
    }
}
