<?php
declare(strict_types=1);
require __DIR__.'/../src/Ticket.php';
require __DIR__.'/../src/TicketRepository.php';
session_set_cookie_params(['httponly'=>true,'samesite'=>'Strict','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
session_start();
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(): never { header('Location: /', true, 303); exit; }
function token(): string { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
$error = '';
$method = $_SERVER['REQUEST_METHOD'];
try {
    if ($method === 'POST') {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(403); exit('Requisição inválida.'); }
        $action = $_POST['action'] ?? '';
        if ($action === 'login') {
            $password = getenv('ADMIN_PASSWORD');
            if ($password && is_string($_POST['password'] ?? null) && hash_equals($password, $_POST['password'])) {
                session_regenerate_id(true); $_SESSION['auth']=true; $_SESSION['csrf']=bin2hex(random_bytes(32)); redirect();
            }
            $error = 'Credenciais inválidas ou senha não configurada.';
        } elseif ($action === 'logout') { $_SESSION=[]; session_destroy(); redirect(); }
    }
    $auth = !empty($_SESSION['auth']);
    if ($auth) {
        $db = new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4',getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
        $repo = new TicketRepository($db);
        if ($method === 'POST' && $action !== 'login') {
            $id = filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            try {
                if ($action === 'create') $repo->create($_POST);
                elseif ($action === 'status' && $id) $repo->updateStatus($id,is_string($_POST['status'] ?? null) ? $_POST['status'] : '');
                elseif ($action === 'delete' && $id) $repo->delete($id);
                else throw new InvalidArgumentException('Operação inválida.');
                redirect();
            } catch (InvalidArgumentException $ex) { $error=$ex->getMessage(); }
        }
        $filter = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
        if (!isset(Ticket::STATUSES[$filter])) $filter='';
        $counts=$repo->counts(); $tickets=$repo->all($filter);
    }
} catch (PDOException $ex) { error_log($ex->getMessage()); http_response_code(503); exit('Banco indisponível. Confira a configuração local.'); }
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>DeskFlow | Chamados de TI</title><link rel="stylesheet" href="/style.css"></head><body>
<header><div class="brand">Desk<span>Flow</span><small> / CENTRAL DE TI</small></div><?php if ($auth): ?><form method="post"><?=token()?><button class="secondary" name="action" value="logout">Sair</button></form><?php endif; ?></header>
<main><?php if ($error): ?><p class="alert" role="alert"><?=e($error)?></p><?php endif; ?>
<?php if (!$auth): ?><section class="panel login"><p class="eyebrow">ACESSO LOCAL</p><h1>Central de suporte</h1><p>Entre com a senha de administrador configurada no ambiente.</p><form method="post"><?=token()?><label>Senha<input required type="password" name="password" autocomplete="current-password"></label><button name="action" value="login">Entrar</button></form></section>
<?php else: ?><p class="eyebrow">OPERAÇÕES / SERVICE DESK</p><h1>Visão geral dos chamados</h1><p>Registre incidentes e acompanhe o atendimento da equipe.</p><section class="metrics"><?php foreach ($counts as $key=>$count): ?><div class="panel"><small><?=e(Ticket::STATUSES[$key])?></small><strong><?=$count?></strong></div><?php endforeach; ?></section>
<div class="workspace"><section class="panel"><h2>Novo chamado</h2><form method="post"><?=token()?><label>Título<input name="title" required maxlength="120" placeholder="Ex.: Falha de conexão"></label><label>Descrição<textarea name="description" required maxlength="4000" rows="5"></textarea></label><label>Prioridade<select name="priority"><?php foreach(Ticket::PRIORITIES as $k=>$v): ?><option value="<?=e($k)?>" <?=$k==='medium'?'selected':''?>><?=e($v)?></option><?php endforeach; ?></select></label><button name="action" value="create">Abrir chamado</button></form></section>
<section class="panel"><div class="toolbar"><h2>Fila de atendimento</h2><form method="get"><select name="status" aria-label="Filtrar status"><option value="">Todos</option><?php foreach(Ticket::STATUSES as $k=>$v): ?><option value="<?=e($k)?>" <?=$filter===$k?'selected':''?>><?=e($v)?></option><?php endforeach; ?></select><button class="secondary">Filtrar</button></form></div>
<?php if(!$tickets): ?><p>Nenhum chamado encontrado.</p><?php endif; ?>
<?php foreach($tickets as $t): ?><article class="ticket"><div class="ticket-title"><small>#<?=e($t['id'])?> · <?=e($t['created_at'])?></small><span class="tag <?=e($t['priority'])?>"><?=e(Ticket::PRIORITIES[$t['priority']])?></span></div><h3><?=e($t['title'])?></h3><p><?=nl2br(e($t['description']))?></p><div class="actions"><form method="post"><?=token()?><input type="hidden" name="id" value="<?=e($t['id'])?>"><select name="status" aria-label="Status do chamado"><?php foreach(Ticket::STATUSES as $k=>$v): ?><option value="<?=e($k)?>" <?=$t['status']===$k?'selected':''?>><?=e($v)?></option><?php endforeach; ?></select><button class="secondary" name="action" value="status">Salvar</button></form><form method="post" data-delete><?=token()?><input type="hidden" name="id" value="<?=e($t['id'])?>"><button class="danger" name="action" value="delete">Excluir</button></form></div></article><?php endforeach; ?></section></div><?php endif; ?></main><footer>DeskFlow · Projeto demonstrativo de portfólio</footer><script src="/app.js"></script></body></html>
