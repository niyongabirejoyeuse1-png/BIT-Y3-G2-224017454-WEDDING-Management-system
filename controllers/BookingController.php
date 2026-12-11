
<?php
require_once "../config/database.php";

class BookingController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllBookings()
    {
        $stmt = $this->pdo->query("
            SELECT b.*, c.groom_name, c.bride_name, v.name AS vendor_name
            FROM bookings b
            LEFT JOIN couples c ON b.couple_id = c.id
            LEFT JOIN vendors v ON b.vendor_id = v.id
            ORDER BY b.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookingById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createBooking($couple_id, $vendor_id, $event_date, $status)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO bookings(couple_id,vendor_id,event_date,status)
            VALUES(?,?,?,?)
        ");
        return $stmt->execute([
            $couple_id,
            $vendor_id,
            $event_date,
            $status
        ]);
    }

    public function updateBooking($id,$couple_id,$vendor_id,$event_date,$status)
    {
        $stmt = $this->pdo->prepare("
            UPDATE bookings
            SET couple_id=?, vendor_id=?, event_date=?, status=?
            WHERE id=?
        ");

        return $stmt->execute([
            $couple_id,
            $vendor_id,
            $event_date,
            $status,
            $id
        ]);
    }

    public function deleteBooking($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>