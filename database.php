<?php
require_once 'config.php';

/**
 * Conecta ao banco de dados MySQL
 * @return mysqli|false Retorna a conexão ou false em caso de erro
 */
function conectarBanco() {
    $conexao = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conexao) {
        die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
    }
    
    // Define o charset para UTF-8
    mysqli_set_charset($conexao, "utf8");
    
    return $conexao;
}

/**
 * Fecha a conexão com o banco de dados
 * @param mysqli $conexao Conexão com o banco de dados
 */
function fecharBanco($conexao) {
    if ($conexao) {
        mysqli_close($conexao);
    }
}

/**
 * Cadastra um novo usuário no banco de dados
 * @param string $nome Nome do usuário
 * @param string $sobrenome Sobrenome do usuário
 * @param string $email E-mail do usuário
 * @param string $senha Senha do usuário (será hasheada)
 * @return array Array com 'sucesso' (bool) e 'mensagem' (string)
 */
function cadastrarUsuario($nome, $sobrenome, $email, $senha) {
    $conexao = conectarBanco();
    
    // Verifica se o e-mail já existe
    $email = mysqli_real_escape_string($conexao, $email);
    $queryVerifica = "SELECT id FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $queryVerifica);
    
    if (mysqli_num_rows($resultado) > 0) {
        fecharBanco($conexao);
        return [
            'sucesso' => false,
            'mensagem' => 'Este e-mail já está cadastrado!'
        ];
    }
    
    // Prepara os dados para inserção
    $nome = mysqli_real_escape_string($conexao, $nome);
    $sobrenome = mysqli_real_escape_string($conexao, $sobrenome);
    
    // Hash da senha usando password_hash (PHP 5.5+)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    
    // Insere o novo usuário
    $query = "INSERT INTO usuarios (nome, sobrenome, email, senha, data_cadastro) 
              VALUES ('$nome', '$sobrenome', '$email', '$senhaHash', NOW())";
    
    if (mysqli_query($conexao, $query)) {
        fecharBanco($conexao);
        return [
            'sucesso' => true,
            'mensagem' => 'Usuário cadastrado com sucesso!'
        ];
    } else {
        $erro = mysqli_error($conexao);
        fecharBanco($conexao);
        return [
            'sucesso' => false,
            'mensagem' => 'Erro ao cadastrar usuário: ' . $erro
        ];
    }
}

/**
 * Autentica um usuário no sistema
 * @param string $email E-mail do usuário
 * @param string $senha Senha do usuário
 * @return array Array com 'sucesso' (bool), 'mensagem' (string) e 'usuario' (array|null)
 */
function fazerLogin($email, $senha) {
    $conexao = conectarBanco();
    
    // Prepara o e-mail para a query
    $email = mysqli_real_escape_string($conexao, $email);
    
    // Busca o usuário pelo e-mail
    $query = "SELECT id, nome, sobrenome, email, senha FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $query);
    
    if (mysqli_num_rows($resultado) == 0) {
        fecharBanco($conexao);
        return [
            'sucesso' => false,
            'mensagem' => 'E-mail ou senha incorretos!'
        ];
    }
    
    $usuario = mysqli_fetch_assoc($resultado);
    
    // Verifica a senha
    if (password_verify($senha, $usuario['senha'])) {
        // Remove a senha do array antes de retornar
        unset($usuario['senha']);
        
        fecharBanco($conexao);
        return [
            'sucesso' => true,
            'mensagem' => 'Login realizado com sucesso!',
            'usuario' => $usuario
        ];
    } else {
        fecharBanco($conexao);
        return [
            'sucesso' => false,
            'mensagem' => 'E-mail ou senha incorretos!'
        ];
    }
}

/**
 * Busca um usuário pelo ID
 * @param int $id ID do usuário
 * @return array|null Array com dados do usuário ou null se não encontrado
 */
function buscarUsuarioPorId($id) {
    $conexao = conectarBanco();
    
    $id = (int)$id;
    $query = "SELECT id, nome, sobrenome, email, data_cadastro FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($conexao, $query);
    
    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        fecharBanco($conexao);
        return $usuario;
    }
    
    fecharBanco($conexao);
    return null;
}

/**
 * Lista todos os usuários (útil para admin)
 * @return array Array com todos os usuários
 */
function listarUsuarios() {
    $conexao = conectarBanco();
    
    $query = "SELECT id, nome, sobrenome, email, data_cadastro FROM usuarios ORDER BY data_cadastro DESC";
    $resultado = mysqli_query($conexao, $query);
    
    $usuarios = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $row;
    }
    
    fecharBanco($conexao);
    return $usuarios;
}
?>

