<?php require '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Rastrear Encomenda | Angola Tech</title>
    <!-- Tailwind CSS -->
    <script src="../assets/browser@4.js"></script>
    <!-- FontAwesome para Ícones -->
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar Simplificada -->
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-gray-800">Angola<span class="text-blue-600">Tech</span></a>
            <a href="index.php" class="text-sm text-gray-500 hover:text-blue-600"><i class="fas fa-home"></i> Voltar</a>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 flex items-center justify-center">
        <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-lg">
            <h1 class="text-2xl font-bold text-center mb-2 text-gray-800">Onde está a minha encomenda?</h1>
            <p class="text-center text-gray-500 text-sm mb-6">Insira o número do seu pedido para ver o estado e baixar a fatura.</p>

            <!-- Formulário de Busca -->
            <form method="GET" class="mb-8">
                <div class="flex gap-2">
                    <input type="number" name="order_id" placeholder="Nº do Pedido (Ex: 15)" required
                           value="<?= $_GET['order_id'] ?? '' ?>"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- Lógica PHP para mostrar resultado -->
            <?php
            if (isset($_GET['order_id'])):
                $id = (int)$_GET['order_id'];
                $stmt = $pdo->prepare("SELECT p.*, f.valor_total, f.imposto_iva FROM pedidos as p inner join faturas as f on f.pedido_id = p.id WHERE p.id = ?");
                $stmt->execute([$id]);
                $pedido = $stmt->fetch();

                if ($pedido):
                    // Definição de Cores e Ícones
                    $statusConfig = [
                        'pendente' => ['color' => 'bg-yellow-100 text-yellow-800', 'icon' => 'fa-clock', 'text' => 'Aguardando Confirmação'],
                        'pago' => ['color' => 'bg-blue-100 text-blue-800', 'icon' => 'fa-check-circle', 'text' => 'Pagamento Confirmado'],
                        'enviado' => ['color' => 'bg-purple-100 text-purple-800', 'icon' => 'fa-truck', 'text' => 'Em Trânsito'],
                        'entregue' => ['color' => 'bg-green-100 text-green-800', 'icon' => 'fa-box-open', 'text' => 'Entregue'],
                        'cancelado' => ['color' => 'bg-red-100 text-red-800', 'icon' => 'fa-times-circle', 'text' => 'Cancelado'],
                    ];
                    $st = $statusConfig[$pedido['status']] ?? $statusConfig['pendente'];
            ?>
                <!-- Card de Resultado -->
                <div class="border border-gray-200 rounded-lg p-6 bg-gray-50 animate-fade-in">
                    <div class="flex justify-between items-center mb-4">
                        <span class="font-bold text-lg">Pedido #<?= str_pad($pedido['id'], 6, '0', STR_PAD_LEFT) ?></span>
                        <span class="text-sm text-gray-500"><?= date('d/m/Y', strtotime($pedido['data_pedido'])) ?></span>
                    </div>
                    
                    <div class="flex items-center gap-3 p-3 rounded-lg <?= $st['color'] ?> mb-4">
                        <i class="fas <?= $st['icon'] ?> text-xl"></i>
                        <span class="font-bold"><?= $st['text'] ?></span>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-6">
                        <p class="flex justify-between"><span>Pedido:</span> <span class="font-bold text-gray-800">Kz <?= number_format($pedido['total_pedido'], 2, ',', '.') ?></span></p>
                        <p class="flex justify-between"><span>IVA (14%):</span> <span class="font-bold text-gray-800">Kz <?= number_format($pedido['imposto_iva'], 2, ',', '.') ?></span></p>
                        <p class="flex justify-between"><span>Total:</span> <span class="font-bold text-gray-800">Kz <?= number_format($pedido['valor_total'], 2, ',', '.') ?></span></p>
                        <p class="flex justify-between"><span>Entrega:</span> <span><?= ucfirst($pedido['tipo_entrega']) ?></span></p>
                        <?php if($pedido['nome_entregador']): ?>
                             <p class="flex justify-between"><span>Responsável:</span> <span class="text-blue-600"><?= $pedido['nome_entregador'] ?></span></p>
                        <?php endif; ?>
                    </div>

                    <!-- Botão de Fatura (Só aparece se NÃO for pendente ou cancelado) -->
                    <?php if ($pedido['status'] !== 'pendente' && $pedido['status'] !== 'cancelado'): ?>
                        <a href="fatura.php?id=<?= $pedido['id'] ?>" target="_blank" class="block w-full text-center bg-gray-800 text-white py-3 rounded-lg font-bold hover:bg-black transition shadow-lg">
                            <i class="fas fa-file-invoice mb-1 mr-2"></i> Baixar Fatura Oficial
                        </a>
                        <p class="text-xs text-center text-gray-500 mt-2">A fatura abre em nova aba para impressão.</p>
                    <?php else: ?>
                        <div class="text-center p-3 border border-dashed border-gray-300 rounded text-gray-400 text-sm">
                            <i class="fas fa-lock"></i> Fatura disponível após confirmação.
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <!-- Erro -->
                <div class="bg-red-50 text-red-600 p-4 rounded-lg text-center border border-red-200">
                    <i class="fas fa-exclamation-triangle mb-2 text-2xl"></i><br>
                    Pedido não encontrado.<br>Verifique o número e tente novamente.
                </div>
            <?php endif; endif; ?>
        </div>
    </main>

    <footer class="bg-white p-4 text-center text-gray-400 text-sm">
        &copy; <?= date('Y') ?> Angola Tech
    </footer>
</body>
</html>