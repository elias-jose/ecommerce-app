<?php
session_start();
require '../config/db.php'; 

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// --- LOGIN ---
if ($action == 'login') {    
    $email = $_POST['email'];
    $senha = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM administradores WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($senha, $admin['senha'])) {
        $_SESSION['log'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];
        header("Location: index.php");
    } else {
        header("Location: login.php?erro=1");
    }
    exit;
}

// Verificar autenticação para as próximas ações
if (!isset($_SESSION['admin_id'])) {
    die(json_encode(['success' => false, 'message' => 'Não autorizado']));
}

// --- ADICIONAR PRODUTO ---
if ($action == 'add_produto') {
    try {
        $nome = $_POST['nome'];
        $preco = $_POST['preco'];
        $stock = $_POST['stock'];
        $marca = $_POST['marca_id'];
        $cat = $_POST['categoria_id'];
        $desc = $_POST['descricao'];
        
        // Upload de Imagem Simples
        $imagem_url = 'https://placehold.co/300'; // Default
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $novo_nome = uniqid() . "." . $ext;
            // Move para a pasta uploads na raiz
            move_uploaded_file($_FILES['imagem']['tmp_name'], "../uploads/" . $novo_nome);
            $imagem_url = "uploads/" . $novo_nome;
        }

        $sql = "INSERT INTO produtos (nome, descricao, preco, stock_atual, categoria_id, marca_id, imagem_url) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $desc, $preco, $stock, $cat, $marca, $imagem_url]);

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// --- APAGAR PRODUTO ---
if ($action == 'delete_produto') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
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

// --- EDITAR PRODUTO COMPLETO ---
if ($action == 'edit_produto') {
    try {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $preco = $_POST['preco'];
        $marca = $_POST['marca_id'];
        $cat = $_POST['categoria_id'];
        $desc = $_POST['descricao'];
        
        // Lógica de Imagem: Só atualiza se o usuário enviou uma nova
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $novo_nome = uniqid() . "." . $ext;
            move_uploaded_file($_FILES['imagem']['tmp_name'], "../uploads/" . $novo_nome);
            $imagem_url = "uploads/" . $novo_nome;
            
            $sql = "UPDATE produtos SET nome=?, descricao=?, preco=?, categoria_id=?, marca_id=?, imagem_url=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $desc, $preco, $cat, $marca, $imagem_url, $id]);
        } else {
            // Sem imagem nova, mantém a antiga
            $sql = "UPDATE produtos SET nome=?, descricao=?, preco=?, categoria_id=?, marca_id=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $desc, $preco, $cat, $marca, $id]);
        }

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// --- AUMENTAR STOCK RÁPIDO ---
if ($action == 'add_stock') {
    try {
        $id = $_POST['id'];
        $qtd = (int)$_POST['qtd'];

        if ($qtd <= 0) {
            throw new Exception("A quantidade deve ser maior que zero.");
        }

        // Atualização atómica (Evita erros se duas pessoas editarem ao mesmo tempo)
        $stmt = $pdo->prepare("UPDATE produtos SET stock_atual = stock_atual + ? WHERE id = ?");
        $stmt->execute([$qtd, $id]);

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
} 

// --- BUSCAR DETALHES DO PEDIDO (ITENS + CLIENTE) ---
if ($action == 'get_pedido_detalhes') {
    $pedido_id = $_POST['id'];

    // 1. Dados do Pedido e Cliente
    $stmt = $pdo->prepare("
        SELECT p.*, c.nome_completo, c.email, c.telefone, c.nif, c.endereco, c.provincia, f.numero_serie, p.metodo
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

// --- ATUALIZAR STATUS DO PEDIDO ---
if ($action == 'update_status') {
    try {
        $pedido_id = $_POST['id'];
        $novo_status = $_POST['status'];

        $stmt = $pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
        $stmt->execute([$novo_status, $pedido_id]);

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// --- ATUALIZAR STATUS E GERAR FATURA ---
if ($action == 'confirmar_pedido') {
    try {
        $pdo->beginTransaction();

        $pedido_id = $_POST['id'];
        $entregador = $_POST['entregador'] ?? 'Balcão'; // Se for recolha na loja
        $status = $_POST['comprastatus'];
        
        // 1. Atualizar Pedido
        $stmt = $pdo->prepare("UPDATE pedidos SET status = ?, nome_entregador = ? WHERE id = ?");
        $stmt->execute([$status, $entregador, $pedido_id]);

        // 2. Verificar se já existe fatura
        $check = $pdo->prepare("SELECT id FROM faturas WHERE pedido_id = ?");
        $check->execute([$pedido_id]);
        
        if (!$check->fetch()) {
            // 3. Gerar Fatura se não existir
            // Buscar totais
            $p = $pdo->prepare("SELECT total_pedido, taxa_entrega FROM pedidos WHERE id = ?");
            $p->execute([$pedido_id]);
            $dados = $p->fetch();

            $serie = "FT-" . date('Y') . "-" . str_pad($pedido_id, 6, '0', STR_PAD_LEFT);
            // Cálculo reverso do IVA (Total inclui tudo)
            $total = $dados['total_pedido'];
            $iva = $total - ($total / 1.14); 

            $stmt_fat = $pdo->prepare("INSERT INTO faturas (pedido_id, numero_serie, valor_liquido, imposto_iva, valor_total, nif_cliente) VALUES (?, ?, ?, ?, ?, ?)");
            // Simplificando: NIF genérico aqui, idealmente buscaria do cliente
            $stmt_fat->execute([$pedido_id, $serie, $total - $iva, $iva, $total, '999999999']);
        }

        $pdo->commit();
        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// --- ADICIONAR NOVO ADMINISTRADOR ---
if ($action == 'add_admin') {
    try {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha_plana = $_POST['senha'];

        // 1. Verificar se o email já existe
        $stmt = $pdo->prepare("SELECT id FROM administradores WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception("Este email já está registado.");
        }

        // 2. Criar Hash da Senha (Segurança)
        $senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);

        // 3. Inserir
        $stmt = $pdo->prepare("INSERT INTO administradores (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha_hash]);

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// --- APAGAR ADMINISTRADOR ---
if ($action == 'delete_admin') {
    $id_para_apagar = $_POST['id'];
    
    // Segurança: Não permitir apagar o próprio utilizador logado
    if ($id_para_apagar == $_SESSION['admin_id']) {
        echo json_encode(['success' => false, 'message' => 'Você não pode apagar a sua própria conta!']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM administradores WHERE id = ?");
    if ($stmt->execute([$id_para_apagar])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao apagar.']);
    }
    exit;
}
?>