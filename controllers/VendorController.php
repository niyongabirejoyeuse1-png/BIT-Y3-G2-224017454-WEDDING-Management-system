<?php
require_once "../config/database.php";

class VendorController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllVendors()
    {
        $stmt = $this->pdo->query("SELECT * FROM vendors ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVendorById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM vendors WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createVendor($name,$service,$phone)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO vendors(name, service, phone)
            VALUES(?,?,?)
        ");

        return $stmt->execute([
            $name,
            $service,
            $phone
        ]);
    }

    public function updateVendor($id,$name,$service,$phone)
    {
        $stmt = $this->pdo->prepare("
            UPDATE vendors
            SET name=?, service=?, phone=?
            WHERE id=?
        ");

        return $stmt->execute([
            $name,
            $service,
            $phone,
            $id
        ]);
    }

    public function deleteVendor($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM vendors WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?><?php
require_once "../config/database.php";

class VendorController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllVendors()
    {
        $stmt = $this->pdo->query("SELECT * FROM vendors ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVendorById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM vendors WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createVendor($name,$service,$phone)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO vendors(name, service, phone)
            VALUES(?,?,?)
        ");

        return $stmt->execute([
            $name,
            $service,
            $phone
        ]);
    }

    public function updateVendor($id,$name,$service,$phone)
    {
        $stmt = $this->pdo->prepare("
            UPDATE vendors
            SET name=?, service=?, phone=?
            WHERE id=?
        ");

        return $stmt->execute([
            $name,
            $service,
            $phone,
            $id
        ]);
    }

    public function deleteVendor($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM vendors WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>