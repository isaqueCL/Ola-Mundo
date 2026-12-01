<?php
declare(strict_types=1);
require __DIR__.'/../src/Product.php';
require __DIR__.'/../src/ProductRepository.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
function respond(int $status, mixed $data=null): never {
    http_response_code($status);
    if ($status!==204) echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function body(): array {
    if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''),'application/json')) respond(415,['error'=>'Use application/json']);
    $raw=file_get_contents('php://input',false,null,0,16385);
    if (strlen($raw)>16384) respond(413,['error'=>'Corpo muito grande']);
    $data=json_decode($raw,true,32,JSON_THROW_ON_ERROR);
    if (!is_array($data) || array_is_list($data)) throw new InvalidArgumentException('Envie um objeto JSON.');
    return $data;
}
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$method=$_SERVER['REQUEST_METHOD'];
if ($path==='/health' && $method==='GET') respond(200,['status'=>'ok','service'=>'inventory-api']);
if (!preg_match('#^/api/products(?:/([1-9][0-9]{0,9}))?/?$#D',$path,$matches)) respond(404,['error'=>'Rota não encontrada']);
$token=getenv('API_TOKEN');
if (!$token) respond(503,['error'=>'API não configurada']);
if (!hash_equals('Bearer '.$token,$_SERVER['HTTP_AUTHORIZATION'] ?? '')) respond(401,['error'=>'Não autorizado']);
$id=isset($matches[1])?(int)$matches[1]:null;
if ($id!==null && $id>2147483647) respond(404,['error'=>'Produto não encontrado']);
$allowed=$id===null?['GET','POST']:['GET','PUT','DELETE'];
if (!in_array($method,$allowed,true)) {header('Allow: '.implode(', ',$allowed)); respond(405,['error'=>'Método não permitido']);}
try {
    $data=in_array($method,['POST','PUT'],true)?Product::validate(body()):[];
    $db=new PDO('pgsql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
    $repo=new ProductRepository($db);
    if ($method==='GET' && $id===null) respond(200,['data'=>$repo->all(($_GET['low_stock'] ?? '')==='1')]);
    if ($method==='GET') { $product=$repo->find($id); respond($product?200:404,$product ?? ['error'=>'Produto não encontrado']); }
    if ($method==='POST') { $product=$repo->create($data); header('Location: /api/products/'.$product['id']); respond(201,$product); }
    if ($method==='PUT') { $product=$repo->update($id,$data); respond($product?200:404,$product ?? ['error'=>'Produto não encontrado']); }
    if ($repo->delete($id)) respond(204);
    respond(404,['error'=>'Produto não encontrado']);
} catch (JsonException) { respond(400,['error'=>'JSON inválido']); }
catch (InvalidArgumentException $ex) { respond(422,['error'=>$ex->getMessage()]); }
catch (PDOException $ex) { if ((string)$ex->getCode()==='23505') respond(409,['error'=>'SKU já cadastrado']); error_log($ex->getMessage()); respond(503,['error'=>'Banco indisponível']); }
