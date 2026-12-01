<?php
declare(strict_types=1);
final class Product {
    public static function validate(array $data): array {
        $sku = is_string($data['sku'] ?? null) ? trim($data['sku']) : '';
        $name = is_string($data['name'] ?? null) ? trim($data['name']) : '';
        $quantity = $data['quantity'] ?? null;
        $price = $data['price_cents'] ?? null;
        if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/D',$sku) || $name==='' || strlen($name)>120 || !is_int($quantity) || $quantity<0 || $quantity>2147483647 || !is_int($price) || $price<0 || $price>2147483647) {
            throw new InvalidArgumentException('Informe SKU, nome, quantidade e preço em centavos válidos (inteiros não negativos).');
        }
        return ['sku'=>$sku,'name'=>$name,'quantity'=>$quantity,'price_cents'=>$price];
    }
}
