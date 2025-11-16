<?php
require_once "/wamp64/www/LocationVoitures/app/models/Database.php";
class CompanyModel
{
    protected $pdo;
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }
    public function createCompany($name)
    {
        $req = "INSERT INTO companies (name) VALUES (:name)";
        $reponse = $this->pdo->prepare($req);

        $result = $reponse->execute([
            ':name' => $name,
        ]);

        return $result ? $this->pdo->lastInsertId() : false;
    }
    public function getCompanyByName($companyName) {
        $req = "SELECT * FROM companies WHERE  name = '$companyName'";
        $reponse = $this->pdo->query($req);
        $company = $reponse->fetch(PDO::FETCH_OBJ);
        return $company;
    }
    public function getAllCompanies() {
        $query = "SELECT id, name FROM companies";
        $stmt = $this->pdo->query($query);
        $companies = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $companies;
    }
}
