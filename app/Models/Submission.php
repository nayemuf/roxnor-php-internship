<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Submission
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data)
    {
        $sql = "INSERT INTO submissions (
            amount, buyer, receipt_id, items, buyer_email, buyer_ip, 
            note, city, phone, hash_key, entry_at, entry_by
        ) VALUES (
            :amount, :buyer, :receipt_id, :items, :buyer_email, :buyer_ip, 
            :note, :city, :phone, :hash_key, :entry_at, :entry_by
        )";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function getAll($filters = [])
    {
        $sql = "SELECT s.*, u.name as entry_by_name 
                FROM submissions s 
                JOIN users u ON s.entry_by = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['user_id'])) {
            $sql .= " AND s.entry_by = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $sql .= " AND s.entry_at BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $filters['start_date'] . ' 00:00:00';
            $params[':end_date'] = $filters['end_date'] . ' 23:59:59';
        }

        $sql .= " ORDER BY s.entry_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
