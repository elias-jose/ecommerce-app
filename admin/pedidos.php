<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require '../config/db.php';

// Busca todos os pedidos com nome do cliente e número da fatura
$sql = "SELECT p.*, c.nome_completo, f.numero_serie 
        FROM pedidos p 
        JOIN clientes c ON p.cliente_id = c.id 
        LEFT JOIN faturas f ON f.pedido_id = p.id 
        ORDER BY p.data_pedido DESC";
$pedidos = $pdo->query($sql)->fetchAll();

// Função auxiliar para cores dos status (Tailwind)
function getStatusColor($status) {
    switch($status) {
        case 'pendente': return 'bg-yellow-100 text-yellow-800';
        case 'pago': return 'bg-blue-100 text-blue-800';
        case 'enviado': return 'bg-purple-100 text-purple-800';
        case 'entregue': return 'bg-green-100 text-green-800';
        case 'cancelado': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Pedidos - Admin</title>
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
<body class="bg-gray-100 h-screen flex overflow-hidden">

    <!-- Sidebar (Menu Lateral) -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col shrink-0">
        <div class="p-6 text-2xl font-bold border-b border-gray-700 flex items-center gap-2">
            <i class="fas fa-shield-alt text-blue-500"></i> Admin
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="index.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-chart-line w-5"></i> Visão Geral
            </a>
            <a href="produtos.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-mobile-alt w-5"></i> Produtos
            </a>
            <a href="pedidos.php" class="flex items-center gap-3 py-2.5 px-4 rounded bg-blue-600 text-white shadow-lg">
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

    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Pedidos e Encomendas</h1>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Data</th>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Fatura</th>
                        <th class="p-4">Total (Kz)</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach($pedidos as $ped): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-mono text-sm">#<?= str_pad($ped['id'], 6, '0', STR_PAD_LEFT) ?></td>
                        <td class="p-4 text-sm"><?= date('d/m/Y H:i', strtotime($ped['data_pedido'])) ?></td>
                        <td class="p-4 font-medium"><?= $ped['nome_completo'] ?></td>
                        <td class="p-4 text-sm text-gray-500"><?= $ped['numero_serie'] ?? 'N/A' ?></td>
                        <td class="p-4 font-bold text-gray-800"><?= number_format($ped['total_pedido'], 2, ',', '.') ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?= getStatusColor($ped['status']) ?>">
                                <?= $ped['status'] ?>
                            </span>
                        </td>
                        <td class="p-4">
                            <button onclick="verDetalhes(<?= $ped['id'] ?>)" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 shadow">
                                Gerir
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if(count($pedidos) == 0): ?>
                <div class="p-8 text-center text-gray-500">Nenhum pedido encontrado.</div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal de Detalhes do Pedido -->
    <div id="modalDetalhes" class="fixed inset-0 bg-black bg-opacity-60 hidden flex justify-center items-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-lg w-full max-w-3xl shadow-2xl flex flex-col max-h-[90vh]">
            
            <!-- Cabeçalho Modal -->
            <div class="p-6 border-b flex justify-between items-center bg-gray-50 rounded-t-lg">
                <h2 class="text-2xl font-bold text-gray-800">Pedido <span id="modalIdDisplay" class="text-blue-600"></span></h2>
                <button onclick="fecharModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>

            <!-- Corpo Modal (Scrollável) -->
            <div class="p-6 overflow-y-auto">
                
                <!-- Info Cliente e Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-blue-50 p-4 rounded border border-blue-100">
                        <h3 class="font-bold text-blue-800 mb-2 border-b border-blue-200 pb-1">Dados do Cliente</h3>
                        <p><strong>Nome:</strong> <span id="modalCliente"></span></p>
                        <p><strong>NIF:</strong> <span id="modalNif"></span></p>
                        <p><strong>Tel:</strong> <span id="modalTel"></span></p>
                        <p><strong>Morada:</strong> <span id="modalEndereco"></span>, <span id="modalProvincia"></span></p>
                    </div>

                    <div class="bg-yellow-50 p-4 rounded border border-yellow-100">
                        <h3 class="font-bold text-yellow-800 mb-2 border-b border-yellow-200 pb-1">Gestão de Status</h3>
                        <label class="block text-sm text-gray-600 mb-1">Situação Atual:</label>
                        <select id="selectStatus" class="w-full border p-2 rounded bg-white mb-3">
                            <option value="pendente">Pendente (A aguardar pagamento)</option>
                            <option value="pago">Pago (A processar)</option>
                            <option value="enviado">Enviado (Em trânsito)</option>
                            <option value="entregue">Entregue (Finalizado)</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                </div>

                <!-- Lista de Itens -->
                <h3 class="font-bold text-lg mb-3">Itens Comprados</h3>
                <div class="border rounded overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-100 text-sm text-gray-600">
                            <tr>
                                <th class="p-3">Produto</th>
                                <th class="p-3">Qtd</th>
                                <th class="p-3 text-right">Preço Unit.</th>
                                <th class="p-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="listaItens">
                            <!-- Preenchido via JS -->
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="p-3 text-right">Total Fatura:</td>
                                <td class="p-3 text-right text-green-700" id="modalTotal"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 my-5">
                    <!-- Coluna Esquerda: Dados -->
                    <div class="bg-gray-50 p-4 rounded border">
                        <h3 class="font-bold text-gray-700 border-b pb-2 mb-2">Logística</h3>
                        <p><strong>Tipo:</strong> <span id="modalTipoEntrega" class="uppercase font-bold text-blue-600"></span></p>
                        <p><strong>Metodo:</strong> <span id="modalMetodo"></span></p>
                        <p><strong>Morada:</strong> <span id="modalEndereco2"></span></p>
                        <p><strong>Estafeta:</strong> <span id="modalEntregador">---</span></p>
                    </div>

                    <!-- Coluna Direita: Ações -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-100">
                        <h3 class="font-bold text-blue-800 mb-3">Validação</h3>
                        
                        <!-- Formulário de Confirmação -->
                        <div id="areaConfirmacao">
                            <label class="block text-sm mb-1">Nome do Entregador/Funcionário:</label>
                            <input type="text" id="inputEntregador" class="w-full border p-2 rounded mb-2" placeholder="Ex: Estafeta José">
                            <button onclick="confirmarEncomenda()" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 font-bold mb-3 shadow">
                                Confirmar Pagamento & Emitir Fatura
                            </button>
                        </div>

                        <!-- Botão de Ver Fatura (Só aparece se confirmado) -->
                        <a id="btnFatura" href="#" target="_blank" class="hidden block w-full text-center bg-gray-800 text-white py-2 rounded hover:bg-black font-bold">
                            <i class="fas fa-file-invoice mb-1 mr-2"></i> Imprimir Fatura
                        </a>
                    </div>
                </div>
            </div>

            

            <!-- Rodapé Modal -->
            <div class="p-4 border-t bg-gray-50 rounded-b-lg text-right">
                <button onclick="fecharModal()" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 font-medium">Fechar</button>
            </div>
        </div>
    </div>

    <script>
        let pedidoAtualId = null;

        function verDetalhes(id) {
            pedidoAtualId = id;
            
            const formData = new FormData();
            formData.append('action', 'get_pedido_detalhes');
            formData.append('id', id);

            fetch('backend.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                const p = data.pedido;
                const itens = data.itens;

                // Preencher dados básicos (Nome, Itens...)
                // Preencher Info Cliente
                document.getElementById('modalIdDisplay').innerText = "#" + p.id.toString().padStart(6, '0');
                document.getElementById('modalCliente').innerText = p.nome_completo;
                document.getElementById('modalNif').innerText = p.nif || 'Consumidor Final';
                document.getElementById('modalTel').innerText = p.telefone || '---';
                document.getElementById('modalEndereco').innerText = p.endereco || '---';
                document.getElementById('modalMetodo').innerText = p.metodo || '---';
                document.getElementById('modalProvincia').innerText = p.provincia;
                document.getElementById('selectStatus').value = p.status;

                // Preencher Tabela de Itens
                let htmlItens = '';
                let totalGeral = 0;

                itens.forEach(item => {
                    const subtotal = item.preco_unitario * item.quantidade;
                    // Formatar moeda Kz
                    const precoF = new Intl.NumberFormat('pt-AO', { style: 'currency', currency: 'AOA' }).format(item.preco_unitario);
                    const subtotalF = new Intl.NumberFormat('pt-AO', { style: 'currency', currency: 'AOA' }).format(subtotal);

                    htmlItens += `
                        <tr class="border-b last:border-0">
                            <td class="p-3 flex items-center gap-3">
                                <img src="../${item.imagem_url}" class="w-10 h-10 rounded object-cover border">
                                <span class="text-sm font-medium">${item.nome}</span>
                            </td>
                            <td class="p-3 text-gray-600">${item.quantidade}</td>
                            <td class="p-3 text-right text-gray-600">${precoF}</td>
                            <td class="p-3 text-right font-medium">${subtotalF}</td>
                        </tr>
                    `;
                });

                document.getElementById('listaItens').innerHTML = htmlItens;
                document.getElementById('modalTotal').innerText = new Intl.NumberFormat('pt-AO', { style: 'currency', currency: 'AOA' }).format(p.total_pedido);


                // Novos campos de Logística
                document.getElementById('modalTipoEntrega').innerText = p.tipo_entrega;
                document.getElementById('modalEndereco2').innerText = p.endereco;
                document.getElementById('modalEntregador').innerText = p.nome_entregador || 'Não atribuído';

                // Lógica dos Botões
                const areaConf = document.getElementById('areaConfirmacao');
                const btnFat = document.getElementById('btnFatura');
                const inputEnt = document.getElementById('inputEntregador');

                if(p.status === 'pendente') {
                    areaConf.classList.remove('hidden');
                    btnFat.classList.add('hidden');
                    // Se for entrega, pede nome, se for loja, pré-preenche
                    inputEnt.value = p.tipo_entrega === 'loja' ? 'Balcão da Loja' : '';
                } else {
                    areaConf.classList.add('hidden');
                    btnFat.classList.remove('hidden');
                    // Link para a página de impressão da fatura
                    btnFat.href = `imprimir_fatura.php?id=${p.id}`; 
                }

                document.getElementById('modalDetalhes').classList.remove('hidden');
            });
        }

        function confirmarEncomenda() {
            const entregador = document.getElementById('inputEntregador').value;
            const Comprastatus = document.getElementById('selectStatus').value;
            if(!entregador) return Swal.fire('Erro', 'Indique o nome do entregador ou funcionário.', 'warning');

            const formData = new FormData();
            formData.append('action', 'confirmar_pedido');
            formData.append('id', pedidoAtualId);
            formData.append('entregador', entregador);
            formData.append('comprastatus', Comprastatus);

            fetch('backend.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Confirmado!', 'Pedido validado e fatura gerada.', 'success')
                    .then(() => location.reload());
                }
            });
        }

        function fecharModal() {
            document.getElementById('modalDetalhes').classList.add('hidden');
        }

        function salvarStatus() {
            const novoStatus = document.getElementById('selectStatus').value;

            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('id', pedidoAtualId);
            formData.append('status', novoStatus);

            fetch('backend.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    fecharModal();
                    Swal.fire('Sucesso', 'O status do pedido foi atualizado.', 'success')
                    .then(() => location.reload());
                } else {
                    Swal.fire('Erro', 'Não foi possível atualizar.', 'error');
                }
            });
        }
    </script>
</body>
</html>