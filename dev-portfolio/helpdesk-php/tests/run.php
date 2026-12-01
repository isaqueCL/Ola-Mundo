<?php
declare(strict_types=1);
require __DIR__.'/../src/Ticket.php';
function check(bool $ok): void { if (!$ok) throw new RuntimeException('Teste falhou'); }
check(Ticket::validate(['title'=>' Teste ','description'=>'Rede','priority'=>'high'])['title']==='Teste');
foreach ([[],['title'=>'x','description'=>'y','priority'=>'invalid'],['title'=>str_repeat('x',121),'description'=>'y','priority'=>'low']] as $data) {
    try { Ticket::validate($data); throw new RuntimeException('Entrada inválida aceita'); } catch (InvalidArgumentException) {}
}
check(Ticket::validateStatus('closed')==='closed');
try { Ticket::validateStatus('unknown'); throw new RuntimeException('Status inválido aceito'); } catch (InvalidArgumentException) {}
echo "6 verificações de domínio passaram.
";
