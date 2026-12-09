<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class ReservationModel
{
    public function __construct(private readonly PDO $db) {}

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO reservations (user_id, guest_name, guest_email, guest_phone, reservation_date,
             reservation_time, party_size, occasion, notes, status)
             VALUES (:user_id, :guest_name, :guest_email, :guest_phone, :reservation_date,
             :reservation_time, :party_size, :occasion, :notes, "pending")'
        );
        $statement->execute([
            ':user_id' => $data['user_id'],
            ':guest_name' => $data['guest_name'],
            ':guest_email' => $data['guest_email'],
            ':guest_phone' => $data['guest_phone'],
            ':reservation_date' => $data['reservation_date'],
            ':reservation_time' => $data['reservation_time'],
            ':party_size' => $data['party_size'],
            ':occasion' => $data['occasion'],
            ':notes' => $data['notes'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function latest(int $limit = 30): array
    {
        $statement = $this->db->prepare('SELECT * FROM reservations ORDER BY created_at DESC LIMIT :limit');
        $statement->bindValue(':limit', max(1, min($limit, 100)), PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function paginateAdmin(int $page, string $search, string $status): array
    {
        $conditions = [];
        $parameters = [];
        if ($search !== '') {
            $conditions[] = '(guest_name LIKE :name_search OR guest_email LIKE :email_search OR guest_phone LIKE :phone_search)';
            $pattern = '%' . $search . '%';
            $parameters[':name_search'] = $pattern;
            $parameters[':email_search'] = $pattern;
            $parameters[':phone_search'] = $pattern;
        }
        if ($status !== '') {
            $conditions[] = 'status = :status';
            $parameters[':status'] = $status;
        }
        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $count = $this->db->prepare('SELECT COUNT(*) FROM reservations' . $where);
        $count->execute($parameters);
        $total = (int) $count->fetchColumn();

        $pageSize = 20;
        $totalPages = max(1, (int) ceil($total / $pageSize));
        $page = min(max(1, $page), $totalPages);
        $offset = ($page - 1) * $pageSize;
        $statement = $this->db->prepare(
            'SELECT * FROM reservations' . $where . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset'
        );
        foreach ($parameters as $key => $value) {
            $statement->bindValue($key, $value);
        }
        $statement->bindValue(':limit', $pageSize, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return [
            'rows' => $statement->fetchAll(),
            'total' => $total,
            'page_size' => $pageSize,
            'page' => $page,
            'total_pages' => $totalPages,
        ];
    }

    public function countByStatus(): array
    {
        return $this->db->query('SELECT status, COUNT(*) AS total FROM reservations GROUP BY status')->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $statement = $this->db->prepare('UPDATE reservations SET status = :status WHERE id = :id');
        $statement->execute([':status' => $status, ':id' => $id]);
        if ($statement->rowCount() > 0) {
            return true;
        }
        $exists = $this->db->prepare('SELECT 1 FROM reservations WHERE id = :id');
        $exists->execute([':id' => $id]);
        return (bool) $exists->fetchColumn();
    }
}
