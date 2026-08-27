<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require '../config/db.php';

// Estatísticas Rápidas
$total_vendas = $pdo->query("SELECT SUM(valor_liquido) FROM faturas")->fetchColumn();
$total_pedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$produtos_baixo_stock = $pdo->query("SELECT COUNT(*) FROM produtos WHERE stock_atual < 5")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Angola Tech</title>
    <!-- Tailwind CSS -->
    <script src="../assets/browser@4.js"></script>
    <!-- FontAwesome para Ícones -->
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="../assets/sweetalert2.js"></script>
    <link href="../assets/sweetalert2.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .scroll-hide::-webkit-scrollbar { display: none; }
        .scroll-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a', // Slate 900
                        secondary: '#3b82f6', // Blue 500
                        accent: '#f59e0b', // Amber 500
                    }
                }
            }
        }
    </script>
</head> 
<body class="bg-gray-100 font-inter">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar (Menu Lateral) -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col shrink-0">
        <div class="p-6 text-2xl font-bold border-b border-gray-700 flex items-center gap-2">
            <i class="fas fa-shield-alt text-blue-500"></i> Admin
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="index.php" class="flex items-center gap-3 py-2.5 px-4 rounded bg-blue-600 text-white shadow-lg">
                <i class="fas fa-chart-line w-5"></i> Visão Geral
            </a>
            <a href="produtos.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-mobile-alt w-5"></i> Produtos
            </a>
            <a href="pedidos.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-shopping-bag w-5"></i> Pedidos
            </a>
            <!-- Link Ativo -->
            <a href="administradores.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-users-cog w-5"></i> Administradores
            </a>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <a href="backend.php?action=logout" class="flex items-center gap-2 justify-center py-2 bg-red-600/80 rounded hover:bg-red-600 transition text-sm font-bold">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="flex-1 overflow-y-auto p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Olá, <?= $_SESSION['admin_nome'] ?></h1>

        <!-- Cards de Estatísticas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Vendas Totais -->
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                        💰
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Faturação Total</p>
                        <p class="text-2xl font-bold">Kz <?= number_format($total_vendas, 2, ',', '.') ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Pedidos -->
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                        📦
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Pedidos Realizados</p>
                        <p class="text-2xl font-bold"><?= $total_pedidos ?></p>
                    </div>
                </div>
            </div>

            <!-- Alerta Stock -->
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                        ⚠️
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Stock Baixo (< 5 un)</p>
                        <p class="text-2xl font-bold"><?= $produtos_baixo_stock ?></p>
                    </div>
                </div> 
            </div>
        </div>

        <!-- Tabela Rápida de Últimos Pedidos (Exemplo visual) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Últimos Pedidos</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-500 border-b">
                        <th class="py-2">ID</th>
                        <th class="py-2">Cliente</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Método</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT p.id, c.nome_completo, p.total_pedido, p.metodo, p.status FROM pedidos p JOIN clientes c ON p.cliente_id = c.id ORDER BY p.data_pedido DESC LIMIT 5");
                    while($row = $stmt->fetch()):
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3">#<?= $row['id'] ?></td>
                        <td class="py-3"><?= $row['nome_completo'] ?></td>
                        <td class="py-3">Kz <?= number_format($row['total_pedido'], 2, ',', '.') ?></td>
                        <td class="py-3"><?= $row['metodo'] ?></td>
                        <td class="py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800"><?= ucfirst($row['status']) ?></span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="mt-4 text-right">
                <a href="pedidos.php" class="text-blue-600 hover:underline">Ver todos os pedidos &rarr;</a>
            </div>
        </div>
    </main>
</div>

</body>
</html>