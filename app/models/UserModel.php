<?php
require_once "/wamp64/www/LocationVoitures/app/models/Database.php";
class UserModel {
protected $pdo;
public function __construct() {
$this->pdo = Database::getInstance()->getConnection();
}

public function getUserByEmail($email) {
    $req = "SELECT ID,name, username, password  FROM users WHERE username = '$email'";
    $reponse = $this->pdo->query($req);
    $users = $reponse->fetch(PDO::FETCH_OBJ);
    return $users;
}

public function createUser($name, $username, $password) {
    $req = "INSERT INTO users (name, username, password) VALUES (:name, :username, :password)";
    $reponse = $this->pdo->prepare($req);
    
    $result = $reponse->execute([
        ':name' => $name,
        ':username' => $username,
        ':password' => $password,
    ]);

    return $result;
}

public function verifyPassword($email, $password) {
    $user = $this->getUserByEmail($email);
    if ($user && password_verify($password, $user['password'])) {
        return true;
    }
    return false;
}
}
?>
