<?php
require_once "/wamp64/www/LocationVoitures/app/models/Database.php";


class RentModel
{
    protected $pdo;
    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function insertRent($user_id, $car_id, $rental_date, $due_date, $total_price)
    {
        $sql = "INSERT INTO rents (user_id, car_id, rental_date, due_date, total_price) VALUES (:user_id, :car_id, :rental_date, :due_date, :total_price)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':user_id' => $user_id,
            ':car_id' => $car_id,
            ':rental_date' => $rental_date,
            ':due_date' => $due_date,
            ':total_price' => $total_price,
        ]);
    }

    public function getReservedDates($car_id)
    {
        $sql = "SELECT rental_date, due_date FROM rents WHERE car_id = :car_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':car_id' => $car_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function isDateRented($carId, $rentalDate, $dueDate)
    {
        $query = $this->pdo->prepare("
            SELECT COUNT(*) AS count 
            FROM rents 
            WHERE car_id = :carId 
            AND (
                (:rentalDate BETWEEN rental_date AND due_date) OR
                (:dueDate BETWEEN rental_date AND due_date) OR
                (rental_date BETWEEN :rentalDate AND :dueDate)
            )
        ");
        $query->bindParam(':carId', $carId, PDO::PARAM_INT);
        $query->bindParam(':rentalDate', $rentalDate, PDO::PARAM_STR);
        $query->bindParam(':dueDate', $dueDate, PDO::PARAM_STR);
        $query->execute();

        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0; 
    }
    public function getReservationsByUserId($userId)
    {
        try {
            $query = "
                SELECT 
                    rents.ID,
                    rents.rental_date,
                    rents.due_date,
                    rents.total_price,
                    cars.name AS car_name,
                    cars.image AS car_image,
                    companies.name AS company_name
                FROM rents
                JOIN cars ON rents.car_id = cars.ID
                JOIN companies ON cars.company_id = companies.ID
                WHERE rents.user_id = :userId
                ORDER BY rents.rental_date DESC";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erreur lors de la récupération des réservations : " . $e->getMessage());
            return [];
        }
    }
    public function getReservationsByCarId($carId)
    {
        try {
            $query = "
                SELECT 
                    rents.rental_date,
                    rents.due_date,
                    cars.name AS car_name,
                    companies.name AS company_name
                FROM rents
                JOIN cars ON rents.car_id = cars.ID
                JOIN companies ON cars.company_id = companies.ID
                WHERE rents.car_id = :carId
                ORDER BY rents.rental_date DESC";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':carId', $carId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erreur lors de la récupération des réservations : " . $e->getMessage());
            return [];
        }
    }
    public function deleteReservation($rentId)
    {
        $sql = "DELETE FROM rents WHERE ID = :rentId";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':rentId' => $rentId]);
    }
}
