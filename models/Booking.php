<?php

class Booking
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function allForUser($userId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.booking_id, b.couple_id, b.vendor_id, b.booking_date, b.amount,
                    b.status, c.groom_name, c.bride_name, v.name AS vendor_name
             FROM bookings b
             JOIN couples c ON c.couple_id = b.couple_id
             JOIN vendors v ON v.vendor_id = b.vendor_id
             WHERE c.user_id = :user_id ORDER BY b.booking_date DESC'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findForUser($bookingId, $userId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.booking_id, b.couple_id, b.vendor_id, b.booking_date, b.amount,
                    b.status, c.groom_name, c.bride_name, v.name AS vendor_name
             FROM bookings b
             JOIN couples c ON c.couple_id = b.couple_id
             JOIN vendors v ON v.vendor_id = b.vendor_id
             WHERE b.booking_id = :booking_id AND c.user_id = :user_id'
        );
        $stmt->execute([':booking_id' => $bookingId, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO bookings (couple_id, vendor_id, booking_date, amount, status)
             VALUES (:couple_id, :vendor_id, :booking_date, :amount, :status)'
        );
        $stmt->execute([
            ':couple_id' => $data['couple_id'],
            ':vendor_id' => $data['vendor_id'],
            ':booking_date' => $data['booking_date'],
            ':amount' => $data['amount'],
            ':status' => $data['status']
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update($bookingId, $data, $userId)
    {
        $stmt = $this->pdo->prepare(
            'UPDATE bookings b JOIN couples c ON c.couple_id = b.couple_id
             SET b.couple_id = :couple_id, b.vendor_id = :vendor_id,
                 b.booking_date = :booking_date, b.amount = :amount, b.status = :status
             WHERE b.booking_id = :booking_id AND c.user_id = :user_id'
        );
        $stmt->execute([
            ':couple_id' => $data['couple_id'],
            ':vendor_id' => $data['vendor_id'],
            ':booking_date' => $data['booking_date'],
            ':amount' => $data['amount'],
            ':status' => $data['status'],
            ':booking_id' => $bookingId,
            ':user_id' => $userId
        ]);
        return $stmt->rowCount() > 0;
    }

    public function delete($bookingId, $userId)
    {
        $stmt = $this->pdo->prepare(
            'DELETE b FROM bookings b JOIN couples c ON c.couple_id = b.couple_id
             WHERE b.booking_id = :booking_id AND c.user_id = :user_id'
        );
        $stmt->execute([':booking_id' => $bookingId, ':user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
