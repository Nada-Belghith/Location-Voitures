<?php
require_once "/wamp64/www/LocationVoitures/app/models/Database.php";

class CarModel
{
    protected $pdo;
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }
    public function getAllCars()
    {
        $query = "SELECT cars.*, companies.name AS company_name 
              FROM cars 
              LEFT JOIN companies ON cars.company_id = companies.id";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getFilteredCars($filters = [])
    {
        $query = "SELECT cars.*, companies.name AS company_name 
              FROM cars 
              LEFT JOIN companies ON cars.company_id = companies.id 
              WHERE 1=1";
        $params = [];

        if (!empty($filters['company_id'])) {
            $query .= " AND cars.company_id = :company_id";
            $params[':company_id'] = $filters['company_id'];
        }

        if (!empty($filters['price_range'])) {
            $priceRange = str_replace('$', '', $filters['price_range']);
            $prices = explode(' - ', $priceRange);
            if (count($prices) === 2) {
                $query .= " AND cars.price BETWEEN :min_price AND :max_price";
                $params[':min_price'] = (float) $prices[0];
                $params[':max_price'] = (float) $prices[1];
            }
        }

        if (!empty($filters['model'])) {
            $query .= " AND model LIKE :model";
            $params[':model'] = "%" . $filters['model'] . "%";
        }
        if (!empty($filters['brand'])) {
            $query .= " AND brand LIKE :brand";
            $params[':brand'] = "%" . $filters['brand'] . "%";
        }
        if (!empty($filters['mileage'])) {
            $query .= " AND mileage = :mileage";
            $params[':mileage'] = $filters['mileage'];
        }
        if (!empty($filters['year'])) {
            $query .= " AND year = :year";
            $params[':year'] = $filters['year'];
        }
        if (!empty($filters['color'])) {
            $query .= " AND color LIKE :color";
            $params[':color'] = "%" . $filters['color'] . "%";
        }
        if (!empty($filters['name'])) {
            $query .= " AND cars.name LIKE :name";
            $params[':name'] = "%" . $filters['name'] . "%";
        }

        if (!empty($filters['sort_price'])) {
            $query .= " ORDER BY cars.price " . ($filters['sort_price'] === 'desc' ? 'DESC' : 'ASC');
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function getCarById($id)
    {
        $query = "SELECT cars.*, companies.name AS company_name 
    FROM cars 
              LEFT JOIN companies ON cars.company_id = companies.id WHERE cars.id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    
    public function getCarsByCompany($companyId) {
        $req = "SELECT * FROM cars WHERE company_id = :companyId";
        $stmt = $this->pdo->prepare($req);
        $stmt->execute([':companyId' => $companyId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
