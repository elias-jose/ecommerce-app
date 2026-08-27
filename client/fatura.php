<?php
require '../config/db.php';

// Validação básica
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Pedido não especificado.");
}

$pedido_id = (int)$_GET['id'];

// Buscar pedido e verificar se já foi aprovado
$stmt = $pdo->prepare("
    SELECT p.*, c.nome_completo, c.nif, c.telefone, f.numero_serie, f.data_emissao, f.valor_total, f.imposto_iva
    FROM pedidos p 
    JOIN clientes c ON p.cliente_id = c.id 
    LEFT JOIN faturas f ON f.pedido_id = p.id 
    WHERE p.id = ?
");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    die("Pedido não encontrado.");
}

// SEGURANÇA: Só mostra a fatura se o status não for pendente e se a fatura existir
if ($pedido['status'] === 'pendente' || empty($pedido['numero_serie'])) {
    die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>
            <h1>Aguardando Confirmação</h1>
            <p>A sua encomenda ainda está em análise pelo administrador.</p>
            <p>Assim que for confirmada, a fatura ficará disponível aqui.</p>
            <a href='index.php'>Voltar à loja</a>
         </div>");
}

// Buscar itens
$stmt = $pdo->prepare("SELECT ip.*, prod.nome FROM itens_pedido ip JOIN produtos prod ON ip.produto_id = prod.id WHERE ip.pedido_id = ?");
$stmt->execute([$pedido_id]);
$itens = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Fatura <?= $pedido['numero_serie'] ?></title>
    <!-- Tailwind CSS -->
    <script src="../assets/browser@4.js"></script>
    <style>
        @media print {
            #no-print { display: none; }
            body { background: white; }
            .fatura-container { box-shadow: none; border: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8 flex flex-col items-center min-h-screen">

    <!-- Botões de Ação -->
    <div class="w-full max-w-[210mm] mb-4 flex justify-between" id="no-print">
        <a href="rastrear.php" class="text-blue-600 hover:underline">← Voltar</a>
        <button onclick="Imprimir();" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            Imprimir / Salvar PDF
        </button>
    </div>

    <!-- Papel A4 -->
    <div class="fatura-container bg-white p-12 shadow-2xl w-[210mm] min-h-[297mm] relative">
        
        <!-- Cabeçalho -->
        <div class="flex justify-between items-start border-b-4 border-blue-900 pb-6 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Angola<span class="text-blue-600">Tech</span></h1>
                <p class="text-gray-500 text-sm mt-1">Comércio de Eletrónicos, Lda.</p>
                <p class="text-gray-500 text-sm">NIF: 5001234567</p>
                <p class="text-gray-500 text-sm">Luanda, Angola</p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-gray-800">FATURA / RECIBO</h2>
                <p class="text-xl font-mono text-blue-700 font-bold mt-2"><?= $pedido['numero_serie'] ?></p>
                <p class="text-sm text-gray-500">Data: <?= date('d/m/Y', strtotime($pedido['data_emissao'])) ?></p>
            </div>
        </div>

        <!-- Dados Cliente e Logística -->
        <div class="grid grid-cols-2 gap-8 mb-8 text-sm">
            <div class="border p-4 rounded bg-gray-50">
                <h3 class="font-bold text-gray-800 mb-2 border-b pb-1">Cliente</h3>
                <p><strong>Nome:</strong> <?= $pedido['nome_completo'] ?></p>
                <p><strong>NIF:</strong> <?= $pedido['nif'] ?: 'n/a' ?></p>
                <p><strong>Tel:</strong> <?= $pedido['telefone'] ?: 'n/a' ?></p>
            </div>
            <div class="border p-4 rounded bg-gray-50">
                <h3 class="font-bold text-gray-800 mb-2 border-b pb-1">Detalhes da Entrega</h3>
                <p class="uppercase"><strong>Método:</strong> <?= $pedido['tipo_entrega'] ?></p>
                <p><strong>Endereço:</strong> <?= $pedido['endereco_entrega'] ?></p>
                <?php if($pedido['nome_entregador']): ?>
                    <p class="mt-1 text-blue-800"><strong>Entregador:</strong> <?= $pedido['nome_entregador'] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabela de Produtos -->
        <table class="w-full text-left mb-6 border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs font-bold">
                    <th class="p-3 border-b-2 border-gray-300">Descrição</th>
                    <th class="p-3 border-b-2 border-gray-300 text-center">Qtd</th>
                    <th class="p-3 border-b-2 border-gray-300 text-right">Preço Unit.</th>
                    <th class="p-3 border-b-2 border-gray-300 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($itens as $item): 
                    $total_linha = $item['quantidade'] * $item['preco_unitario'];
                ?>
                <tr class="border-b text-sm">
                    <td class="p-3"><?= $item['nome'] ?></td>
                    <td class="p-3 text-center"><?= $item['quantidade'] ?></td>
                    <td class="p-3 text-right"><?= number_format($item['preco_unitario'], 2, ',', '.') ?> Kz</td>
                    <td class="p-3 text-right font-medium"><?= number_format($total_linha, 2, ',', '.') ?> Kz</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totais -->
        <div class="flex justify-end">
            <div class="w-1/2">
                <!-- Taxa de Entrega -->
                <?php if($pedido['taxa_entrega'] > 0): ?>
                <div class="flex justify-between py-2 border-b text-sm text-blue-700">
                    <span>Taxa de Entrega (10%):</span>
                    <span class="font-bold"><?= number_format($pedido['taxa_entrega'], 2, ',', '.') ?> Kz</span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between py-3 mt-2">
                    <span class="font-bold text-xl text-gray-900">IVA (14%):</span>
                    <span class="font-bold text-xl text-blue-900"><?= number_format($pedido['imposto_iva'], 2, ',', '.') ?> Kz</span>
                </div>

                <!-- Total Final -->
                <div class="flex justify-between py-3 mt-2">
                    <span class="font-bold text-xl text-gray-900">TOTAL:</span>
                    <span class="font-bold text-xl text-blue-900"><?= number_format($pedido['valor_total'], 2, ',', '.') ?> Kz</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="absolute bottom-12 left-12 right-12 text-center text-xs text-gray-400 border-t pt-4">
            Angola Tech - Soluções Tecnológicas.<br>
            Este documento foi processado por computador e serve de recibo.
        </div>
    </div>

    <script>
        function Imprimir () {
            document.getElementById('no-print').setAttribute('class', 'hidden')
            window.print()
        }
    </script>
</body>
</html>