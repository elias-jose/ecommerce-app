<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require '../config/db.php';

// Busca todos os administradores
$admins = $pdo->query("SELECT * FROM administradores ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Administradores - Angola Tech</title>
    <!-- Tailwind CSS -->
    <script src="../assets/browser@4.js"></script>
    <!-- FontAwesome para Ícones -->
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="../assets/sweetalert2.js"></script>
    <link href="../assets/sweetalert2.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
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
            <a href="pedidos.php" class="flex items-center gap-3 py-2.5 px-4 rounded hover:bg-gray-700 text-gray-300">
                <i class="fas fa-shopping-bag w-5"></i> Pedidos
            </a>
            <!-- Link Ativo -->
            <a href="administradores.php" class="flex items-center gap-3 py-2.5 px-4 rounded bg-blue-600 text-white shadow-lg">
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
    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Equipa de Gestão</h1>
                <p class="text-gray-500 text-sm mt-1">Gerir quem tem acesso ao painel da loja.</p>
            </div>
            <button onclick="abrirModal()" class="bg-blue-900 text-white px-5 py-2.5 rounded hover:bg-blue-800 shadow-lg flex items-center gap-2 transition">
                <i class="fas fa-plus"></i> Novo Admin
            </button>
        </div>

        <!-- Tabela -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b text-gray-600 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Nome</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Data de Criação</th>
                        <th class="p-4 text-center">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach($admins as $admin): ?>
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-4 text-gray-500 text-sm">#<?= $admin['id'] ?></td>
                        <td class="p-4 font-bold text-gray-800">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    <?= substr($admin['nome'], 0, 1) ?>
                                </div>
                                <?= $admin['nome'] ?>
                                <?php if($admin['id'] == $_SESSION['admin_id']): ?>
                                    <span class="bg-green-100 text-green-700 text-[10px] px-2 py-0.5 rounded-full border border-green-200">Você</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="p-4 text-gray-600 text-sm"><?= $admin['email'] ?></td>
                        <td class="p-4 text-gray-500 text-sm"><?= date('d/m/Y H:i', strtotime($admin['criado_em'])) ?></td>
                        <td class="p-4 text-center">
                            <?php if($admin['id'] != $_SESSION['admin_id']): ?>
                                <button onclick="apagarAdmin(<?= $admin['id'] ?>)" class="text-red-400 hover:text-red-600 p-2 rounded hover:bg-red-50 transition" title="Remover Acesso">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            <?php else: ?>
                                <span class="text-gray-300 cursor-not-allowed"><i class="fas fa-lock"></i></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Adicionar Admin -->
    <div id="modalAdmin" class="fixed inset-0 bg-black/60 hidden flex justify-center items-center z-50 backdrop-blur-sm transition-opacity">
        <div class="bg-white p-8 rounded-2xl w-full max-w-md shadow-2xl transform transition-all scale-100">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Novo Administrador</h2>
                <button onclick="fecharModal()" class="text-gray-400 hover:text-red-500 text-2xl transition">&times;</button>
            </div>
            
            <form id="formAdmin">
                <input type="hidden" name="action" value="add_admin">
                
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nome Completo</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fas fa-user"></i></span>
                        <input type="text" name="nome" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Ex: Maria Silva" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Email de Acesso</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="admin@angolatech.ao" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Senha</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-400"><i class="fas fa-key"></i></span>
                        <input type="password" name="senha" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="********" required minlength="6">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Mínimo de 6 caracteres.</p>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="fecharModal()" class="px-5 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-medium transition">Cancelar</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 text-white rounded-lg hover:bg-blue-800 font-medium shadow-md transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Criar Conta
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Funções do Modal
        function abrirModal() {
            const modal = document.getElementById('modalAdmin');
            modal.classList.remove('hidden');
            // Pequena animação de entrada (opcional)
            modal.querySelector('div').classList.add('scale-100');
            modal.querySelector('div').classList.remove('scale-95');
        }

        function fecharModal() {
            document.getElementById('modalAdmin').classList.add('hidden');
        }

        // Submissão do Formulário
        document.getElementById('formAdmin').addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            // Feedback de carregamento
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> A processar...';
            btn.disabled = true;

            fetch('backend.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;

                if(data.success) {
                    fecharModal();
                    Swal.fire({
                        icon: 'success',
                        title: 'Conta Criada!',
                        text: 'O novo administrador já pode aceder.',
                        confirmButtonColor: '#1e3a8a'
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Erro', data.message, 'error');
                }
            });
        });

        // Função de Apagar
        function apagarAdmin(id) {
            Swal.fire({
                title: 'Remover Administrador?',
                text: "Esta conta perderá o acesso imediatamente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Sim, remover',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'delete_admin');
                    formData.append('id', id);

                    fetch('backend.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire('Removido!', 'O administrador foi apagado.', 'success')
                            .then(() => location.reload());
                        } else {
                            Swal.fire('Atenção', data.message, 'warning');
                        }
                    });
                }
            })
        }
    </script>
</body>
</html>