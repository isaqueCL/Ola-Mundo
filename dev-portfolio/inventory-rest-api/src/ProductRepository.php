<?php
declare(strict_types=1);
final class ProductRepository {
    public function __construct(private PDO $db) {}
    public function all(bool $lowStock): array {
        $sql='SELECT * FROM products'.($lowStock?' WHERE quantity <= 5':'').' ORDER BY id';
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find(int $id): ?array {
        $s=$this->db->prepare('SELECT * FROM products WHERE id=:id'); $s->execute(['id'=>$id]); return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function create(array $data): array {
        $s=$this->db->prepare('INSERT INTO products(sku,name,quantity,price_cents) VALUES (:sku,:name,:quantity,:price_cents) RETURNING *'); $s->execute(Product::validate($data)); return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function update(int $id,array $data): ?array {
        $s=$this->db->prepare('UPDATE products SET sku=:sku,name=:name,quantity=:quantity,price_cents=:price_cents WHERE id=:id RETURNING *'); $s->execute(Product::validate($data)+['id'=>$id]); return $s->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function delete(int $id): bool {
        $s=$this->db->prepare('DELETE FROM products WHERE id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0;
    }
}
