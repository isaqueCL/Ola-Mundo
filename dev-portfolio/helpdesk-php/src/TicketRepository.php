<?php
declare(strict_types=1);
final class TicketRepository {
    public function __construct(private PDO $db) {}
    public function all(string $status = ''): array {
        $sql = 'SELECT * FROM tickets';
        $params = [];
        if ($status !== '') { $sql .= ' WHERE status = :status'; $params['status'] = Ticket::validateStatus($status); }
        $stmt = $this->db->prepare($sql.' ORDER BY id DESC');
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function counts(): array {
        $result = array_fill_keys(array_keys(Ticket::STATUSES), 0);
        foreach ($this->db->query('SELECT status, COUNT(*) AS total FROM tickets GROUP BY status') as $row) $result[$row['status']] = (int)$row['total'];
        return $result;
    }
    public function create(array $data): void {
        $stmt = $this->db->prepare('INSERT INTO tickets (title,description,priority) VALUES (:title,:description,:priority)');
        $stmt->execute(Ticket::validate($data));
    }
    public function updateStatus(int $id, string $status): void {
        $stmt = $this->db->prepare('UPDATE tickets SET status=:status WHERE id=:id');
        $stmt->execute(['status'=>Ticket::validateStatus($status),'id'=>$id]);
    }
    public function delete(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM tickets WHERE id=:id');
        $stmt->execute(['id'=>$id]);
    }
}
