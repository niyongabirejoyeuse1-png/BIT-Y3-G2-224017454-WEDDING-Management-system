<?php

class Vendor
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all($search = '')
    {
        $sql = 'SELECT vendor_id, name, service_type, price, contact_email FROM vendors';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE name LIKE :name OR service_type LIKE :service_type';
            $params[':name'] = '%' . $search . '%';
            $params[':service_type'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY name';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($vendorId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT vendor_id, name, service_type, price, contact_email
             FROM vendors WHERE vendor_id = :vendor_id'
        );
        $stmt->execute([':vendor_id' => $vendorId]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO vendors (name, service_type, price, contact_email)
             VALUES (:name, :service_type, :price, :contact_email)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':service_type' => $data['service_type'],
            ':price' => $data['price'],
            ':contact_email' => $data['contact_email']
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update($vendorId, $data)
    {
        $stmt = $this->pdo->prepare(
            'UPDATE vendors SET name = :name, service_type = :service_type,
             price = :price, contact_email = :contact_email WHERE vendor_id = :vendor_id'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':service_type' => $data['service_type'],
            ':price' => $data['price'],
            ':contact_email' => $data['contact_email'],
            ':vendor_id' => $vendorId
        ]);
        return $stmt->rowCount() > 0;
    }

    public function delete($vendorId)
    {
        $stmt = $this->pdo->prepare('DELETE FROM vendors WHERE vendor_id = :vendor_id');
        $stmt->execute([':vendor_id' => $vendorId]);
        return $stmt->rowCount() > 0;
    }
}
