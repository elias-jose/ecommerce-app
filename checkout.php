<?php
session_start();
require 'config/db.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['itens'])) {
    echo json_encode(['success' => false, 'message' => 'Carrinho vazio']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Dados do Cliente e Logística
    $dadosCli = $input['cliente'];
    $tipo_entrega = $dadosCli['tipoEntrega'];
    $metodo = $dadosCli['pagMod'];
    $endereco = ($tipo_entrega == 'entrega') ? $dadosCli['endereco'] : 'Recolha na Loja';
    
    // Buscar dados    
    $cliente_id = isset($_SESSION['id']) ? $_SESSION['id'] : 0;

    if (!$cliente_id) throw new Exception("Usuário não encontrado.");

    //$stmt = $pdo->query("SELECT * FROM clientes WHERE id = {$cliente_id}")->fetch();


    // Processar Itens e Stock
    $subtotal = 0;
    
    // Agrupar contagem
    $contagem = [];
    foreach ($input['itens'] as $item) $contagem[$item['id']] = ($contagem[$item['id']] ?? 0) + 1;

    foreach ($contagem as $prod_id => $qtd) {
        // SELECT FOR UPDATE bloqueia a linha para evitar vendas simultâneas do mesmo stock
        $stmt = $pdo->prepare("SELECT preco, stock_atual FROM produtos WHERE id = ? FOR UPDATE");
        $stmt->execute([$prod_id]);
        $prod = $stmt->fetch();

        if (!$prod) throw new Exception("Produto ID $prod_id não existe.");
        
        // VERIFICAÇÃO DE STOCK (Obrigatório)
        if ($prod['stock_atual'] < $qtd) {
            throw new Exception("Stock insuficiente para o produto ID $prod_id.");
        }

        // REDUÇÃO DE STOCK (Imediata)
        $pdo->prepare("UPDATE produtos SET stock_atual = stock_atual - ? WHERE id = ?")->execute([$qtd, $prod_id]);

        $subtotal += ($prod['preco'] * $qtd);

        // Prepara para inserir nos itens
        $itens_db[] = ['id' => $prod_id, 'qtd' => $qtd, 'preco' => $prod['preco']];
    }

    // Calcular Taxas
    $taxa_entrega = 0;
    if ($tipo_entrega === 'entrega') {
        $taxa_entrega = $subtotal * 0.10; // 10%
    }
    $total_final = $subtotal + $taxa_entrega;

    // Criar Pedido (Status PENDENTE)
    $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_id, total_pedido, status, tipo_entrega, taxa_entrega, endereco_entrega, metodo) VALUES (?, ?, 'pendente', ?, ?, ?, ?)");
    $stmt->execute([$cliente_id, $total_final, $tipo_entrega, $taxa_entrega, $endereco, $metodo]);
    $pedido_id = $pdo->lastInsertId();

    // Inserir Itens
    $stmt_item = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
    foreach ($itens_db as $item) {
        $stmt_item->execute([$pedido_id, $item['id'], $item['qtd'], $item['preco']]);
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'pedido_id' => $pedido_id]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>