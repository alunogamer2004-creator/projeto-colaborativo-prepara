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
if (!isset($dados['firstName']) || !isset($dados['lastName']) || 
    !isset($dados['email']) || !isset($dados['password'])) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Dados incompletos. Por favor, preencha todos os campos.'
    ]);
    exit;
}

$nome = trim($dados['firstName']);
$sobrenome = trim($dados['lastName']);
$email = trim($dados['email']);
$senha = $dados['password'];

// Validações básicas
if (empty($nome) || empty($sobrenome) || empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Todos os campos são obrigatórios!'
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

// Valida tamanho da senha
if (strlen($senha) < 6) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'A senha deve ter no mínimo 6 caracteres!'
    ]);
    exit;
}

// Verifica confirmação de senha se fornecida
if (isset($dados['confirmPassword']) && $senha !== $dados['confirmPassword']) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'As senhas não coincidem!'
    ]);
    exit;
}

// Tenta cadastrar o usuário
$resultado = cadastrarUsuario($nome, $sobrenome, $email, $senha);

if ($resultado['sucesso']) {
    http_response_code(201);
} else {
    http_response_code(400);
}

echo json_encode($resultado);
?>

