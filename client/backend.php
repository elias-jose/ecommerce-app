<?php
session_start();
require '../config/db.php'; 

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// --- LOGIN ---
if ($action == 'login') {    
    $email = $_POST['email'];
    $senha = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE email = ?");
    $stmt->execute([$email]);
    $cliente = $stmt->fetch();

    if ($cliente && password_verify($senha, $cliente['senha'])) {
        $_SESSION['log'] = true;
        $_SESSION['id'] = $cliente['id'];
        $_SESSION['nome'] = $cliente['nome_completo'];
        header("Location: index.php");
    } else {
        header("Location: login.php?erro=1");
    }
    exit;
}

// --- REGISTRO ---
if ($action == 'register') {
    $nome     = $_POST['username'];
    $email    = $_POST['email'];
    $terminal = $_POST['terminal'];
    $senha    = $_POST['password'];

    $stmt = $pdo->prepare("SELECT count(*) FROM clientes WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetchColumn() > 0) {
        header("Location: registrar.php?erro=2");
    }

    $senha_crip = password_hash($senha, PASSWORD_DEFAULT);

    $register = $pdo->prepare("INSERT INTO clientes SET nome_completo = ?, email = ?, senha = ?, telefone = ?");
    $register->execute([$nome, $email, $senha_crip, $terminal]);

    if ($register) {
        header("Location: registrar.php?success=1");
    } else {
        header("Location: registrar.php?erro=1");
    }
    exit;
}


// Verificar autenticação para as próximas ações
if (!isset($_SESSION['id'])) {
    die(json_encode(['success' => false, 'message' => 'Não autorizado']));
}


// --- LOGOUT ---
if ($action == 'logout') {
    session_destroy();
    header("Location: ../");
    exit;
}

// --- OBTER DADOS DE UM PRODUTO (Para preencher o modal de edição) ---
if ($action == 'get_produto') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode($stmt->fetch());
    exit;
}

// --- BUSCAR DETALHES DO PEDIDO (ITENS + CLIENTE) ---
if ($action == 'get_pedido_detalhes') {
    $pedido_id = $_POST['id'];

    // 1. Dados do Pedido e Cliente
    $stmt = $pdo->prepare("
        SELECT p.*, c.nome_completo, c.email, c.telefone, c.nif, c.endereco, c.provincia, f.numero_serie 
        FROM pedidos p 
        JOIN clientes c ON p.cliente_id = c.id 
        LEFT JOIN faturas f ON f.pedido_id = p.id
        WHERE p.id = ?
    ");
    $stmt->execute([$pedido_id]);
    $pedido = $stmt->fetch();

    // 2. Itens do Pedido
    $stmt_itens = $pdo->prepare("
        SELECT ip.*, prod.nome, prod.imagem_url 
        FROM itens_pedido ip 
        JOIN produtos prod ON ip.produto_id = prod.id 
        WHERE ip.pedido_id = ?
    ");
    $stmt_itens->execute([$pedido_id]);
    $itens = $stmt_itens->fetchAll();

    echo json_encode(['pedido' => $pedido, 'itens' => $itens]);
    exit;
}

?>