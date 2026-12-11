<?php
require_once "../config/database.php";

class CoupleController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllCouples()
    {
        $stmt = $this->pdo->query("SELECT * FROM couples ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCoupleById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM couples WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createCouple($groom_name,$bride_name,$email,$phone)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO couples(groom_name, bride_name, email, phone)
            VALUES(?,?,?,?)
        ");

        return $stmt->execute([
            $groom_name,
            $bride_name,
            $email,
            $phone
        ]);
    }

    public function updateCouple($id,$groom_name,$bride_name,$email,$phone)
    {
        $stmt = $this->pdo->prepare("
            UPDATE couples
            SET groom_name=?, bride_name=?, email=?, phone=?
            WHERE id=?
        ");

        return $stmt->execute([
            $groom_name,
            $bride_name,
            $email,
            $phone,
            $id
        ]);
    }

    public function deleteCouple($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM couples WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>