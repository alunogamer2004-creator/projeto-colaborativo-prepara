<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'database.php';

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido'
    ]);
    exit;
}

// Obtém os dados do POST
$dados = json_decode(file_get_contents('php://input'), true);

// Se não veio JSON, tenta pegar do POST normal
if (!$dados) {
    $dados = $_POST;
}

// Valida os dados recebidos
if (!isset($dados['email']) || !isset($dados['password'])) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'E-mail e senha são obrigatórios!'
    ]);
    exit;
}

$email = trim($dados['email']);
$senha = $dados['password'];

// Validações básicas
if (empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'E-mail e senha são obrigatórios!'
    ]);
    exit;
}

// Valida formato de e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'E-mail inválido!'
    ]);
    exit;
}

// Tenta fazer login
$resultado = fazerLogin($email, $senha);

if ($resultado['sucesso']) {
    http_response_code(200);
    
    // Inicia a sessão se ainda não estiver iniciada
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Salva dados do usuário na sessão
    $_SESSION['usuario_id'] = $resultado['usuario']['id'];
    $_SESSION['usuario_nome'] = $resultado['usuario']['nome'];
    $_SESSION['usuario_email'] = $resultado['usuario']['email'];
} else {
    http_response_code(401);
}

echo json_encode($resultado);
?>

