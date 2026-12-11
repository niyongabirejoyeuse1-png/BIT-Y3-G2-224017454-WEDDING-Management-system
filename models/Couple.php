<?php

class Couple
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function allForUser($userId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT couple_id, groom_name, bride_name, wedding_date, budget
             FROM couples WHERE user_id = :user_id ORDER BY wedding_date'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findForUser($coupleId, $userId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT couple_id, groom_name, bride_name, wedding_date, budget
             FROM couples WHERE couple_id = :couple_id AND user_id = :user_id'
        );
        $stmt->execute([':couple_id' => $coupleId, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    public function create($data, $userId)
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO couples (groom_name, bride_name, wedding_date, budget, user_id)
             VALUES (:groom_name, :bride_name, :wedding_date, :budget, :user_id)'
        );
        $stmt->execute([
            ':groom_name' => $data['groom_name'],
            ':bride_name' => $data['bride_name'],
            ':wedding_date' => $data['wedding_date'],
            ':budget' => $data['budget'],
            ':user_id' => $userId
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update($coupleId, $data, $userId)
    {
        $stmt = $this->pdo->prepare(
            'UPDATE couples SET groom_name = :groom_name, bride_name = :bride_name,
             wedding_date = :wedding_date, budget = :budget
             WHERE couple_id = :couple_id AND user_id = :user_id'
        );
        $stmt->execute([
            ':groom_name' => $data['groom_name'],
            ':bride_name' => $data['bride_name'],
            ':wedding_date' => $data['wedding_date'],
            ':budget' => $data['budget'],
            ':couple_id' => $coupleId,
            ':user_id' => $userId
        ]);
        return $stmt->rowCount() > 0;
    }

    public function delete($coupleId, $userId)
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM couples WHERE couple_id = :couple_id AND user_id = :user_id'
        );
        $stmt->execute([':couple_id' => $coupleId, ':user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
