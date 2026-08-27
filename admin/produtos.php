<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require '../config/db.php';

// Busca dados para os selects
$marcas = $pdo->query("SELECT * FROM marcas")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
// Busca produtos
$produtos = $pdo->query("SELECT p.*, m.nome as marca_nome, c.nome as cat_nome FROM produtos p LEFT JOIN marcas m ON p.marca_id = m.id LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Admin</title>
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
            <a href="produtos.php" class="flex items-center gap-3 py-2.5 px-4 rounded bg-blue-600 text-white shadow-lg">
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

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Gerir Produtos</h1>
            <button onclick="toggleModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center gap-2">
                <span>+</span> Novo Produto
            </button>
        </div>

        <!-- Tabela -->
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">Img</th>
                        <th class="p-4">Nome</th>
                        <th class="p-4">Marca</th>
                        <th class="p-4">Preço (Kz)</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($produtos as $prod): ?>
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-4">
                            <img src="../<?= $prod['imagem_url'] ?>" class="w-12 h-12 object-cover rounded bg-gray-200 border border-gray-300">
                        </td>
                        <td class="p-4 font-bold text-gray-800"><?= $prod['nome'] ?></td>
                        <td class="p-4 text-sm text-gray-600"><?= $prod['marca_nome'] ?></td>
                        <td class="p-4 text-green-700 font-mono font-bold">Kz <?= number_format($prod['preco'], 2, ',', '.') ?></td>
                        
                        <!-- Coluna de Stock Melhorada -->
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <span class="<?= $prod['stock_atual'] < 5 ? 'text-red-600 font-bold' : 'text-gray-800' ?>">
                                    <?= $prod['stock_atual'] ?> un.
                                </span>
                                <!-- Botão Rápido de + Stock -->
                                <button onclick="adicionarStockRapido(<?= $prod['id'] ?>, '<?= $prod['nome'] ?>')" 
                                        class="bg-green-100 text-green-700 hover:bg-green-200 p-1 rounded-full px-2 text-xs font-bold"
                                        title="Adicionar entrada de stock">
                                    + Add
                                </button>
                            </div>
                        </td>

                        <td class="p-4 flex gap-2">
                            <!-- Botão Editar -->
                            <button onclick="abrirModalEditar(<?= $prod['id'] ?>)" class="text-blue-500 hover:text-blue-700 p-1 border border-blue-200 rounded hover:bg-blue-50" title="Editar Detalhes">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>

                            <!-- Botão Apagar -->
                            <button onclick="deletarProduto(<?= $prod['id'] ?>)" class="text-red-500 hover:text-red-700 p-1 border border-red-200 rounded hover:bg-red-50" title="Apagar Produto">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Adicionar Produto -->
    <div id="modalProduto" class="fixed inset-0 bg-black bg-opacity-50 hidden flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg w-full max-w-lg shadow-2xl">
            <h2 class="text-2xl font-bold mb-4">Adicionar Produto</h2>
            <form id="formProduto" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_produto">
                
                <div class="grid grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-bold mb-1">Nome</label>
                        <input type="text" name="nome" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Preço (Kz)</label>
                        <input type="number" step="0.01" name="preco" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-bold mb-1">Marca</label>
                        <select name="marca_id" class="w-full border p-2 rounded">
                            <?php foreach($marcas as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Categoria</label>
                        <select name="categoria_id" class="w-full border p-2 rounded">
                            <?php foreach($categorias as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-bold mb-1">Descrição</label>
                    <textarea name="descricao" class="w-full border p-2 rounded" rows="2"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Stock Inicial</label>
                        <input type="number" name="stock" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Imagem</label>
                        <input type="file" name="imagem" class="w-full text-sm border p-2 rounded" accept="image/*">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="toggleModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar Produto -->
    <div id="modalEditar" class="fixed inset-0 bg-black bg-opacity-50 hidden flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg w-full max-w-lg shadow-2xl relative">
            <button onclick="fecharModalEditar()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 text-xl">&times;</button>
            <h2 class="text-2xl font-bold mb-4 text-blue-900">Editar Produto</h2>
            
            <form id="formEditar" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_produto">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="grid grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-bold mb-1">Nome</label>
                        <input type="text" name="nome" id="edit_nome" class="w-full border p-2 rounded bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Preço (Kz)</label>
                        <input type="number" step="0.01" name="preco" id="edit_preco" class="w-full border p-2 rounded bg-gray-50" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-bold mb-1">Marca</label>
                        <select name="marca_id" id="edit_marca" class="w-full border p-2 rounded bg-gray-50">
                            <?php foreach($marcas as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Categoria</label>
                        <select name="categoria_id" id="edit_categoria" class="w-full border p-2 rounded bg-gray-50">
                            <?php foreach($categorias as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-bold mb-1">Descrição</label>
                    <textarea name="descricao" id="edit_descricao" class="w-full border p-2 rounded bg-gray-50" rows="2"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">Alterar Imagem (Opcional)</label>
                    <input type="file" name="imagem" class="w-full text-sm border p-2 rounded bg-gray-50" accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Deixe em branco para manter a imagem atual.</p>
                </div>

                <div class="flex justify-end gap-2 border-t pt-4">
                    <button type="button" onclick="fecharModalEditar()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 font-medium">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            document.getElementById('modalProduto').classList.toggle('hidden');
        }

        document.getElementById('formProduto').addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            fetch('backend.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire('Sucesso', 'Produto adicionado!', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Erro', data.message, 'error');
                }
            });
        });

        function deletarProduto(id) {
            Swal.fire({
                title: 'Tem a certeza?',
                text: "Esta ação não pode ser revertida!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sim, apagar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'delete_produto');
                    formData.append('id', id);

                    fetch('backend.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire('Apagado!', 'Produto removido.', 'success').then(() => location.reload());
                        }
                    });
                }
            })
        }

        // --- FUNÇÕES DE STOCK RÁPIDO ---
        function adicionarStockRapido(id, nome) {
            Swal.fire({
                title: 'Entrada de Stock',
                text: `Quantas unidades de "${nome}" chegaram?`,
                input: 'number',
                inputAttributes: {
                    min: 1,
                    step: 1
                },
                showCancelButton: true,
                confirmButtonText: 'Adicionar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#10B981', // Verde Tailwind
                showLoaderOnConfirm: true,
                preConfirm: (qtd) => {
                    if (!qtd) Swal.showValidationMessage('Insira uma quantidade válida');
                    
                    // Prepara os dados
                    const formData = new FormData();
                    formData.append('action', 'add_stock');
                    formData.append('id', id);
                    formData.append('qtd', qtd);

                    return fetch('backend.php', { method: 'POST', body: formData })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) throw new Error(data.message);
                            return data;
                        })
                        .catch(error => Swal.showValidationMessage(`Erro: ${error}`));
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Stock Atualizado!',
                        text: 'As unidades foram adicionadas com sucesso.',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                }
            });
        }

        // --- FUNÇÕES DE EDIÇÃO ---

        function abrirModalEditar(id) {
            // Busca os dados atuais do produto via AJAX
            const formData = new FormData();
            formData.append('action', 'get_produto');
            formData.append('id', id);

            fetch('backend.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(produto => {
                    // Preenche o formulário
                    document.getElementById('edit_id').value = produto.id;
                    document.getElementById('edit_nome').value = produto.nome;
                    document.getElementById('edit_preco').value = produto.preco;
                    document.getElementById('edit_descricao').value = produto.descricao;
                    document.getElementById('edit_marca').value = produto.marca_id;
                    document.getElementById('edit_categoria').value = produto.categoria_id;
                    
                    // Mostra o modal
                    document.getElementById('modalEditar').classList.remove('hidden');
                });
        }

        function fecharModalEditar() {
            document.getElementById('modalEditar').classList.add('hidden');
        }

        // Submissão do Formulário de Edição
        document.getElementById('formEditar').addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            fetch('backend.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    fecharModalEditar();
                    Swal.fire('Atualizado!', 'Os dados do produto foram alterados.', 'success')
                        .then(() => location.reload());
                } else {
                    Swal.fire('Erro', data.message, 'error');
                }
            });
        });
    </script>
</body>
</html>