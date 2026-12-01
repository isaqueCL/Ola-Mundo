<?php
declare(strict_types=1);
require __DIR__.'/../src/Product.php';
$valid=['sku'=>'NET-1','name'=>'Cabo','quantity'=>0,'price_cents'=>1500];
if(Product::validate($valid)!==$valid) throw new RuntimeException('Validação válida falhou');
foreach ([['quantity'=>-1],['price_cents'=>2.5],['sku'=>'x y'],['name'=>' '],['quantity'=>'2'],['price_cents'=>2147483648]] as $patch) {
    try { Product::validate(array_replace($valid,$patch)); throw new RuntimeException('Entrada inválida aceita'); } catch (InvalidArgumentException) {}
}
echo "7 verificações de domínio passaram.\n";
