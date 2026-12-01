<?php
declare(strict_types=1);
final class Ticket {
    public const PRIORITIES = ['low'=>'Baixa','medium'=>'Média','high'=>'Alta'];
    public const STATUSES = ['open'=>'Aberto','in_progress'=>'Em andamento','closed'=>'Resolvido'];
    public static function validate(array $data): array {
        $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
        $description = is_string($data['description'] ?? null) ? trim($data['description']) : '';
        $priority = is_string($data['priority'] ?? null) ? $data['priority'] : '';
        if ($title === '' || strlen($title)>120 || $description === '' || strlen($description)>4000 || !isset(self::PRIORITIES[$priority])) {
            throw new InvalidArgumentException('Informe título (até 120 bytes), descrição (até 4000 bytes) e prioridade válida.');
        }
        return compact('title','description','priority');
    }
    public static function validateStatus(string $status): string {
        if (!isset(self::STATUSES[$status])) throw new InvalidArgumentException('Status inválido.');
        return $status;
    }
}
