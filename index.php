<?php
session_start();
require 'config/db.php';

// 1. Buscar Marcas para o Filtro
$marcas = $pdo->query("SELECT * FROM marcas")->fetchAll();

// 2. Buscar Produtos com Joins
$sql = "SELECT p.*, m.nome as marca_nome, c.nome as cat_nome 
        FROM produtos p 
        LEFT JOIN marcas m ON p.marca_id = m.id 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        WHERE p.stock_atual > 0 
        ORDER BY p.id DESC";
$produtos = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-pt"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angola Tech | A melhor loja de smartphones</title>
    
    <!-- Tailwind CSS -->
    <script src="assets/browser@4.js"></script>
    <!-- FontAwesome para Ícones -->
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="assets/sweetalert2.js"></script>
    <link href="assets/sweetalert2.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="assets/html2pdf.bundle.min.js"></script>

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
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- NAVBAR FIXO -->
    <nav class="bg-white/90 backdrop-blur-md fixed w-full z-50 shadow-sm border-b border-gray-100">
        <div class="container mx-auto px-4 h-16 flex justify-between items-center">
            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-primary text-white rounded flex items-center justify-center font-bold text-lg group-hover:bg-secondary transition">
                    A
                </div>
                <span class="text-xl font-bold tracking-tight text-primary">Angola<span class="text-secondary">Tech</span></span>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden md:flex bg-gray-100 rounded-full px-4 py-2 w-1/3 border focus-within:border-secondary transition relative">
                <input type="text" 
                       id="search-input" 
                       placeholder="Procurar iPhone, Samsung..." 
                       class="bg-transparent w-full outline-none text-sm text-gray-600">
                <button id="search-btn" class="text-gray-400 hover:text-secondary">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <!-- Menu Direita -->
            <div class="flex items-center gap-4">
                <!-- Link Rastrear (NOVO) -->
                <a href="client/" class="hidden md:flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                    <i class="fas fa-user-tie"></i> Área Cliente
                </a>

                <!-- Botão Admin -->
                <a href="admin/" class="hidden md:flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-primary border border-gray-200 px-3 py-1.5 rounded-full transition">
                    <i class="fas fa-lock"></i> Área Admin
                </a>

                <!-- Carrinho -->
                <button onclick="verCarrinho()" class="relative p-2 text-gray-600 hover:text-secondary transition">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span id="cart-count" class="absolute top-0 right-0 bg-accent text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-white transform scale-0 transition-transform duration-200">0</span>
                </button>
                
                <!-- Menu Mobile Icon -->
                <button class="md:hidden text-gray-600 text-xl"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="pt-24 pb-12 bg-primary text-white relative overflow-hidden">
        <!-- Elementos decorativos de fundo -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-blue-900 to-transparent opacity-50"></div>
        <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-secondary rounded-full filter blur-[100px] opacity-20"></div>

        <div class="container mx-auto px-4 relative z-10 grid md:grid-cols-2 gap-8 items-center">
            <div class="space-y-6 text-center md:text-left">
                <span class="inline-block bg-white/10 text-accent px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase border border-white/10">
                    🚀 Novidades em Luanda
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    Tecnologia que <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary to-blue-300">Conecta Você.</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-lg mx-auto md:mx-0">
                    Encontre os melhores smartphones e acessórios com entrega rápida em toda Angola. Qualidade garantida e pagamento facilitado.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="#produtos" class="bg-secondary hover:bg-blue-600 text-white px-8 py-3 rounded-full font-bold transition shadow-lg shadow-blue-500/30">
                        Ver Ofertas
                    </a>
                </div>
            </div>
            <!-- Imagem Hero (Placeholder Ilustrativo) -->
            <div class="hidden md:block relative">
                <img src="https://placehold.co/600x400/1e293b/FFF?text=iPhone+15+Pro+Max" alt="Smartphone Hero" class="rounded-2xl shadow-2xl border-4 border-white/10 rotate-2 hover:rotate-0 transition duration-500">
                
                <!-- Card Flutuante -->
                <div class="absolute -bottom-6 -left-6 bg-white text-gray-800 p-4 rounded-xl shadow-xl flex items-center gap-3 animate-bounce">
                    <div class="bg-green-100 p-2 rounded-full text-green-600"><i class="fas fa-check"></i></div>
                    <div>
                        <p class="text-xs text-gray-500">Stock Disponível</p>
                        <p class="font-bold text-sm">Entrega em 24h</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- FILTROS (SCROLL HORIZONTAL) -->
    <div class="sticky top-16 z-40 bg-gray-50/95 backdrop-blur border-b border-gray-200 py-4 shadow-sm">
        <div class="container mx-auto px-4">
            <div class="flex gap-3 overflow-x-auto scroll-hide pb-1">
                <button onclick="filtrar('todos')" class="filter-btn active whitespace-nowrap px-5 py-2 rounded-full bg-primary text-white text-sm font-medium shadow-md transition">
                    Tudo
                </button>
                <?php foreach($marcas as $m): ?>
                    <button onclick="filtrar('<?= strtolower($m['nome']) ?>')" class="filter-btn whitespace-nowrap px-5 py-2 rounded-full bg-white text-gray-600 border border-gray-200 text-sm font-medium hover:border-secondary hover:text-secondary transition shadow-sm">
                        <?= $m['nome'] ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- LISTA DE PRODUTOS -->
    <main id="produtos" class="flex-grow container mx-auto px-4 py-12">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Destaques da Semana</h2>
            <span class="text-sm text-gray-500 hidden md:inline"><?= count($produtos) ?> produtos encontrados</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($produtos as $prod): ?>
                <!-- Card Produto -->
                <div class="produto-card group bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col" data-marca="<?= strtolower($prod['marca_nome']) ?>">
                    
                    <!-- Imagem -->
                    <div class="relative h-64 bg-gray-50 overflow-hidden p-6 flex items-center justify-center">
                        <img src="<?= $prod['imagem_url'] ?>" alt="<?= $prod['nome'] ?>" class="max-h-full max-w-full object-contain group-hover:scale-110 transition duration-500">
                        
                        <!-- Badge Marca -->
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-gray-600 shadow-sm uppercase">
                            <?= $prod['marca_nome'] ?>
                        </span>
                        
                        <?php if($prod['stock_atual'] < 5): ?>
                            <span class="absolute top-4 right-4 bg-red-100 text-red-600 px-2 py-1 rounded text-xs font-bold shadow-sm">
                                Últimas un.
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Conteúdo -->
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex-grow">
                            <h3 class="text-lg font-bold text-gray-800 line-clamp-2 mb-1 group-hover:text-secondary transition">
                                <?= $prod['nome'] ?>
                            </h3>
                            <p class="text-gray-400 text-xs mb-3 line-clamp-2"><?= $prod['descricao'] ?></p>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-400">Preço</span>
                                <span class="text-xl font-bold text-primary">Kz <?= number_format($prod['preco'], 2, ',', '.') ?></span>
                            </div>
                            <button onclick="adicionarAoCarrinho(<?= $prod['id'] ?>, '<?= $prod['nome'] ?>', <?= $prod['preco'] ?>)" 
                                    class="bg-gray-100 hover:bg-secondary hover:text-white text-gray-800 w-10 h-10 rounded-full flex items-center justify-center transition shadow-sm group-hover:bg-primary group-hover:text-white">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Mensagem de "Não Encontrado" (Oculta por padrão) -->
        <div id="no-results" class="hidden text-center py-12">
            <div class="text-6xl text-gray-200 mb-4"><i class="fas fa-search"></i></div>
            <h3 class="text-xl font-bold text-gray-600">Nenhum produto encontrado.</h3>
            <p class="text-gray-400">Tente procurar por outra marca ou modelo.</p>
            <button onclick="limparPesquisa()" class="mt-4 text-secondary font-bold hover:underline">Ver todos os produtos</button>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 pt-12 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <span class="text-2xl font-bold text-primary">Angola<span class="text-secondary">Tech</span></span>
                    <p class="text-gray-500 text-sm mt-4">Sua loja de confiança em Luanda para produtos eletrônicos originais com garantia.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Links Úteis</h4>
                    <ul class="text-sm text-gray-500 space-y-2">
                        <li><a href="#" class="hover:text-secondary">Termos de Serviço</a></li>
                        <li><a href="admin/login.php" class="hover:text-secondary">Login Funcionários</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contacto</h4>
                    <ul class="text-sm text-gray-500 space-y-2">
                        <li><i class="fas fa-map-marker-alt w-5 text-center"></i> Talatona, Luanda</li>
                        <li><i class="fas fa-phone w-5 text-center"></i> +244 923 000 000</li>
                        <li><i class="fas fa-envelope w-5 text-center"></i> geral@angolatech.ao</li>
                    </ul>
                </div>
            </div>
            <div class="text-center text-xs text-gray-400 border-t pt-6">
                &copy; <?= date('Y') ?> Angola Tech. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <!-- MODELO DE FATURA (Invisível na tela, usado apenas para gerar o PDF) -->
    <div id="invoice-box" class="hidden">
        <div class="p-8 bg-white text-gray-800 font-sans" style="width: 800px;">
            
            <!-- Cabeçalho -->
            <div class="flex justify-between items-start border-b-2 border-gray-800 pb-6 mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-1">Angola<span class="text-blue-600">Tech</span></h1>
                    <p class="text-sm text-gray-500">Comércio de Eletrónicos, Lda.</p>
                    <p class="text-sm text-gray-500">NIF: 5001234567</p>
                    <p class="text-sm text-gray-500">Talatona, Luanda - Angola</p>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-gray-700">FATURA / RECIBO</h2>
                    <p class="text-gray-500 font-mono mt-1" id="inv-number">FT-0000-000</p>
                    <p class="text-gray-500 text-sm mt-1">Data: <span id="inv-date">--/--/----</span></p>
                </div>
            </div>

            <!-- Dados do Cliente -->
            <div class="mb-8 p-4 bg-gray-50 rounded border border-gray-200">
                <h3 class="font-bold text-gray-700 mb-2 border-b pb-1">Dados do Cliente</h3>
                <p class="text-sm"><strong>Nome:</strong> <span id="inv-client-name">Cliente</span></p>
                <p class="text-sm"><strong>NIF:</strong> <span id="inv-client-nif">Consumidor Final</span></p>
            </div>

            <!-- Tabela de Itens -->
            <table class="w-full text-left mb-8 border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                        <th class="p-3 border-b">Descrição</th>
                        <th class="p-3 border-b text-center">Qtd</th>
                        <th class="p-3 border-b text-right">Preço Unit.</th>
                        <th class="p-3 border-b text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="inv-items">
                    <!-- Itens inseridos via JS -->
                </tbody>
            </table>

            <!-- Totais -->
            <div class="flex justify-end">
                <div class="w-1/2">
                    <div class="flex justify-between py-2 border-b">
                        <span class="font-bold text-gray-600">Subtotal:</span>
                        <span class="text-gray-800" id="inv-subtotal">Kz 0,00</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="font-bold text-gray-600">IVA (14%):</span>
                        <span class="text-gray-800" id="inv-tax">Kz 0,00</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="font-bold text-xl text-gray-900">TOTAL A PAGAR:</span>
                        <span class="font-bold text-xl text-blue-600" id="inv-total">Kz 0,00</span>
                    </div>
                </div>
            </div>

            <!-- Rodapé -->
            <div class="mt-12 pt-6 border-t border-gray-300 text-center text-xs text-gray-400">
                <p>Os bens ou serviços foram colocados à disposição do adquirente na data do documento.</p>
                <p>Processado por computador • Angola Tech App</p>
                <p class="mt-2 font-mono">Obrigado pela preferência!</p>
            </div>
        </div>
    </div>

    

    <?php 

    if (!isset($_SESSION['log'])) {
    ?>
        <script>

           function error_session () {
              const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
                });

                Toast.fire({
                    icon: 'warning',
                    title: `Inicie sessão para poder realizar esta acção em área cliente!`
                })
           }

           function adicionarAoCarrinho () {
              error_session()
           }

           function filtrar(marca) {
                // Limpa o texto da barra de pesquisa para evitar conflitos
                if(searchInput) searchInput.value = '';
                if(noResultsMsg) noResultsMsg.classList.add('hidden');

                // Estilo dos botões
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-white', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
                });
                
                // O 'event' é passado automaticamente pelo onclick no HTML
                if(event && event.target) {
                    event.target.classList.remove('bg-white', 'text-gray-600', 'border');
                    event.target.classList.add('bg-primary', 'text-white', 'shadow-md');
                }

                // Filtragem dos cards
                const cards = document.querySelectorAll('.produto-card');
                cards.forEach(card => {
                    if(marca === 'todos' || card.dataset.marca === marca) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
           }

           function verCarrinho () {
              error_session()
           }

           // --- LÓGICA DA BARRA DE PESQUISA ---

            const searchInput = document.getElementById('search-input');
            const noResultsMsg = document.getElementById('no-results');

            // Evento de digitar (Tempo real)
            searchInput.addEventListener('input', function(e) {
                const termo = e.target.value.toLowerCase().trim();
                executarPesquisa(termo);
            });

            // Evento do botão de lupa (opcional, pois o input já faz tudo)
            document.getElementById('search-btn').addEventListener('click', function() {
                searchInput.focus();
            });

            function executarPesquisa(termo) {
                const cards = document.querySelectorAll('.produto-card');
                let visiveis = 0;

                // 1. Reseta visualmente os botões de filtro de marca para "Tudo"
                // Isso evita confusão (ex: estar na aba Samsung e procurar iPhone)
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-white', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-600', 'border');
                });
                // Ativa o primeiro botão (Tudo)
                const btnTudo = document.querySelector('.filter-btn'); 
                if(btnTudo) {
                    btnTudo.classList.add('bg-primary', 'text-white', 'shadow-md');
                    btnTudo.classList.remove('bg-white', 'text-gray-600', 'border');
                }

                // 2. Filtra os cards
                cards.forEach(card => {
                    // Busca o nome do produto dentro do h3
                    const nomeProduto = card.querySelector('h3').innerText.toLowerCase();
                    // Opcional: Buscar também na descrição ou na marca
                    const marcaProduto = card.dataset.marca; 

                    if (nomeProduto.includes(termo) || marcaProduto.includes(termo)) {
                        card.classList.remove('hidden');
                        visiveis++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                // 3. Controle da mensagem "Não encontrado"
                if (visiveis === 0) {
                    noResultsMsg.classList.remove('hidden');
                } else {
                    noResultsMsg.classList.add('hidden');
                }
            }

            function limparPesquisa() {
                searchInput.value = '';
                executarPesquisa(''); // Roda pesquisa vazia para mostrar tudo
                searchInput.focus();
            }
        </script>
    <?php 
    } else {
    ?>
        <!-- JS DO CARRINHO E FILTROS -->
        <script>
            // --- LÓGICA DE FILTRO VISUAL ---
            function filtrar(marca) {
                // Limpa o texto da barra de pesquisa para evitar conflitos
                if(searchInput) searchInput.value = '';
                if(noResultsMsg) noResultsMsg.classList.add('hidden');

                // Estilo dos botões
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-white', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
                });
                
                // O 'event' é passado automaticamente pelo onclick no HTML
                if(event && event.target) {
                    event.target.classList.remove('bg-white', 'text-gray-600', 'border');
                    event.target.classList.add('bg-primary', 'text-white', 'shadow-md');
                }

                // Filtragem dos cards
                const cards = document.querySelectorAll('.produto-card');
                cards.forEach(card => {
                    if(marca === 'todos' || card.dataset.marca === marca) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            }

            // --- LÓGICA DO CARRINHO (LOCALSTORAGE) ---
            let cart = JSON.parse(localStorage.getItem('angolaTechCart')) || [];
           
            function atualizarContador() {
                const el = document.getElementById('cart-count');
                if(el) el.innerText = cart.length;
                if(cart.length > 0) {
                    el.classList.remove('scale-0');
                } else {
                    el.classList.add('scale-0');
                }
            }

            function adicionarAoCarrinho(id, nome, preco) {
                cart.push({id, nome, preco});
                localStorage.setItem('angolaTechCart', JSON.stringify(cart));
                atualizarContador();
                
                // Toast Notification (Mais moderno que o Alert padrão)
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                Toast.fire({
                    icon: 'success',
                    title: `${nome} adicionado!`
                });
            }

            function verCarrinho() {
                if(cart.length === 0) {
                    Swal.fire('Carrinho Vazio', 'Adicione produtos primeiro.', 'info');
                    return;
                }

                // Calcula Subtotal
                let subtotal = cart.reduce((sum, item) => sum + item.preco, 0);
                const subtotalF = subtotal.toLocaleString('pt-AO', {minimumFractionDigits: 2});

                // HTML do Formulário dentro do SweetAlert
                const htmlForm = `
                    <div class="text-left font-sans text-sm">
                        <div class="bg-gray-50 p-2 rounded mb-4 max-h-40 overflow-y-auto border">
                            ${cart.map(i => `<div class="flex justify-between border-b py-1"><span>${i.nome}</span><span>Kz ${i.preco.toLocaleString('pt-AO')}</span></div>`).join('')}
                        </div>
                        
                        <div class="font-bold text-right mb-4 text-lg">Subtotal: Kz ${subtotalF}</div>

                        <hr class="mb-4">

                        <label class="block font-bold mb-1">Dados do Cliente</label>
                        
                        <input id="swal-nome" class="w-full border p-2 rounded mb-2" placeholder="Seu Nome Completo" value="<?= $_SESSION['nome'] ?>">
                        <input id="swal-nif" class="w-full border p-2 rounded mb-4" placeholder="NIF (Opcional)">
                        <div>
                            <label class="block font-bold mb-1">Método de pagamento</label>
                            <select id="swal-select" name="metodo" class="w-full border p-2 rounded mb-4">
                                <option value="Cash">Cash - Em dinheiro</option>
                                <option value="MCX Express">MCX Express</option>
                                <option value="Cartão">Cartão</option>
                                <option value="Transferência/Depósito">Transferência/Depósito</option>

                            </select>
                        </div>

                        <label class="block font-bold mb-1">Método de Entrega</label>
                        <div class="flex gap-4 mb-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="entrega" value="loja" checked onchange="toggleEndereco(false)">
                                <span>Levantar na Loja (Grátis)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="entrega" value="entrega" onchange="toggleEndereco(true)">
                                <span>Entrega ao Domicílio (+10%)</span>
                            </label>
                        </div>

                        <div id="div-endereco" class="hidden animate-fade-in">
                            <label class="block font-bold mb-1">Morada de Entrega</label>
                            <textarea id="swal-endereco" class="w-full border p-2 rounded mb-2" placeholder="Província, Município, Rua, Ponto de referência..."></textarea>
                            <div class="bg-blue-50 text-blue-800 p-2 rounded text-xs">
                                * Será adicionada uma taxa de 10% (Kz ${(subtotal * 0.10).toLocaleString('pt-AO')}) ao total.
                            </div>
                        </div>
                    </div>
                `;

                Swal.fire({
                    title: 'Finalizar Encomenda',
                    html: htmlForm,
                    width: '600px',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar Pedido',
                    cancelButtonText: 'Continuar a Comprar',
                    confirmButtonColor: '#10B981',
                    preConfirm: () => {
                        const nome = document.getElementById('swal-nome').value;
                        const nif = document.getElementById('swal-nif').value;
                        const tipoEntrega = document.querySelector('input[name="entrega"]:checked').value;
                        const endereco = document.getElementById('swal-endereco').value;
                        
                        const pagMod = document.getElementById('swal-select').value;

                        if (!nome) return Swal.showValidationMessage('Por favor, insira o seu nome.');
                        if (tipoEntrega === 'entrega' && !endereco) return Swal.showValidationMessage('Para entregas, a morada é obrigatória.');

                        return { nome, nif, tipoEntrega, endereco, pagMod };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        enviarPedido(result.value);
                    }
                });
            }

            // Função auxiliar para mostrar/ocultar campo de endereço
            window.toggleEndereco = function(mostrar) {
                const div = document.getElementById('div-endereco');
                if(mostrar) div.classList.remove('hidden');
                else div.classList.add('hidden');
            }

            function enviarPedido(dadosCliente) {
                Swal.fire({ title: 'A processar...', didOpen: () => Swal.showLoading() });

                fetch('checkout.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ 
                        itens: cart,
                        cliente: dadosCliente 
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        localStorage.removeItem('angolaTechCart');
                        cart = [];
                        atualizarContador();
                        
                        // MUDANÇA: Não gera PDF aqui. Apenas avisa.
                        Swal.fire({
                            icon: 'success',
                            title: 'Pedido Recebido!',
                            html: `O seu pedido <b>#${data.pedido_id}</b> foi registado.<br>
                                   Aguarde a validação do administrador.<br>
                                   Assim que confirmado, a fatura estará disponível no seu painel.`,
                            confirmButtonText: 'Entendido'
                        });
                    } else {
                        Swal.fire('Erro', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Erro', 'Falha na conexão', 'error'));
            }

            function removerItem(index) {
                cart.splice(index, 1);
                localStorage.setItem('angolaTechCart', JSON.stringify(cart));
                atualizarContador();
                Swal.close(); // Fecha o modal atual
                setTimeout(verCarrinho, 100); // Reabre atualizado
            }

            function processarCompra(dadosCart) {
                // 1. Mostrar Loading
                Swal.fire({
                    title: 'A processar...',
                    text: 'Estamos a validar o stock e a gerar a sua fatura.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });

                // 2. Enviar para o PHP
                fetch('checkout.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ itens: dadosCart })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        // 3. Sucesso: Limpar carrinho
                        localStorage.removeItem('angolaTechCart');
                        const cartBackup = [...cart]; // Guarda cópia para gerar PDF
                        cart = [];
                        atualizarContador();

                        // 4. Gerar PDF Automaticamente
                        gerarFaturaPDF(data, cartBackup);

                        // 5. Mensagem final
                        Swal.fire({
                            icon: 'success',
                            title: 'Compra Efetuada!',
                            text: `Pedido #${data.pedido_id} confirmado. A sua fatura foi descarregada.`,
                            confirmButtonColor: '#10B981'
                        });
                    } else {
                        Swal.fire('Erro', data.message, 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Erro', 'Falha na comunicação com o servidor.', 'error');
                });
            }

            // --- LÓGICA DA BARRA DE PESQUISA ---

            const searchInput = document.getElementById('search-input');
            const noResultsMsg = document.getElementById('no-results');

            // Evento de digitar (Tempo real)
            searchInput.addEventListener('input', function(e) {
                const termo = e.target.value.toLowerCase().trim();
                executarPesquisa(termo);
            });

            // Evento do botão de lupa (opcional, pois o input já faz tudo)
            document.getElementById('search-btn').addEventListener('click', function() {
                searchInput.focus();
            });

            function executarPesquisa(termo) {
                const cards = document.querySelectorAll('.produto-card');
                let visiveis = 0;

                // 1. Reseta visualmente os botões de filtro de marca para "Tudo"
                // Isso evita confusão (ex: estar na aba Samsung e procurar iPhone)
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-white', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-600', 'border');
                });
                // Ativa o primeiro botão (Tudo)
                const btnTudo = document.querySelector('.filter-btn'); 
                if(btnTudo) {
                    btnTudo.classList.add('bg-primary', 'text-white', 'shadow-md');
                    btnTudo.classList.remove('bg-white', 'text-gray-600', 'border');
                }

                // 2. Filtra os cards
                cards.forEach(card => {
                    // Busca o nome do produto dentro do h3
                    const nomeProduto = card.querySelector('h3').innerText.toLowerCase();
                    // Opcional: Buscar também na descrição ou na marca
                    const marcaProduto = card.dataset.marca; 

                    if (nomeProduto.includes(termo) || marcaProduto.includes(termo)) {
                        card.classList.remove('hidden');
                        visiveis++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                // 3. Controle da mensagem "Não encontrado"
                if (visiveis === 0) {
                    noResultsMsg.classList.remove('hidden');
                } else {
                    noResultsMsg.classList.add('hidden');
                }
            }

            function limparPesquisa() {
                searchInput.value = '';
                executarPesquisa(''); // Roda pesquisa vazia para mostrar tudo
                searchInput.focus();
            }

            function gerarFaturaPDF(dadosServidor, itensCarrinho) {
                // A. Preencher os dados no HTML Oculto
                document.getElementById('inv-number').innerText = dadosServidor.fatura_ref;
                document.getElementById('inv-date').innerText = dadosServidor.data_emissao;
                
                // Lista de Itens
                const tbody = document.getElementById('inv-items');
                tbody.innerHTML = '';
                
                let subtotalGeral = 0;

                itensCarrinho.forEach(item => {
                    const totalItem = item.preco; // No carrinho simples, cada linha é 1 unidade
                    subtotalGeral += totalItem;
                    
                    const tr = document.createElement('tr');
                    tr.className = 'border-b text-sm';
                    tr.innerHTML = `
                        <td class="p-3">${item.nome}</td>
                        <td class="p-3 text-center">1</td>
                        <td class="p-3 text-right">${item.preco.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'})}</td>
                        <td class="p-3 text-right font-medium">${totalItem.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'})}</td>
                    `;
                    tbody.appendChild(tr);
                });

                // Cálculos de IVA (Exemplo: Preço inclui IVA ou soma-se IVA)
                // Aqui assumimos que o preço do produto já é o final, então extraímos o IVA para mostrar
                // Base = Total / 1.14
                const taxaIVA = 0.14;
                const baseIncidencia = subtotalGeral / (1 + taxaIVA);
                const valorIVA = subtotalGeral - baseIncidencia;

                document.getElementById('inv-subtotal').innerText = baseIncidencia.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'});
                document.getElementById('inv-tax').innerText = valorIVA.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'});
                document.getElementById('inv-total').innerText = subtotalGeral.toLocaleString('pt-AO', {style: 'currency', currency: 'AOA'});

                // B. Configuração do html2pdf
                const elemento = document.getElementById('invoice-box');
                
                // Tornar visível temporariamente para renderizar (truque CSS) ou clonar
                // O html2pdf consegue renderizar elementos hidden se configurado, mas o mais seguro é:
                elemento.classList.remove('hidden'); 

                const opt = {
                    margin:       10, // margens em mm
                    filename:     `Fatura_${dadosServidor.fatura_ref}.pdf`,
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 2 }, // Melhora a qualidade do texto
                    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };

                // C. Gerar e Salvar
                html2pdf().set(opt).from(elemento).save().then(() => {
                    // Esconder novamente após gerar
                    elemento.classList.add('hidden');
                });
            }

            // Inicializar
            atualizarContador();
        </script>

    <?php 
    }
    ?>

    
</body>
</html>