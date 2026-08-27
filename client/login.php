<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Login Cliente - Angola Tech</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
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
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; padding: 20px; border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background: #fff; }
    </style>
</head>
<body>
    <div class="login-card"> 
        <div class="text-center mb-4">
            <a href="../index.php" class="flex justify-center items-center gap-2 group fw-bold mb-3">
                <div class="w-8 h-8 text-white rounded flex items-center justify-center font-bold text-lg hover:bg-secondary transition" style="background-color: #0f172a;">
                    A
                </div>
                <span class="text-xl font-bold tracking-tight" style="color: #0f172a">Angola<span style="color: #3b82f6">Tech</span></span>
            </a>
            <?php if(isset($_GET['erro'])): ?>
                <div class="bg-red-100 text-red-700 p-2 mb-4 rounded text-sm text-center">Dados incorretos.</div>
            <?php endif; ?>
            <p class="text-muted">Introduza as suas credenciais</p>
        </div>

        <form id="formLogin" action="backend.php" method="post">
            <input type="hidden" name="action" value="login">
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="exemplo@dominio.com" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Iniciar sessão</button>
            <p class="text-muted text-center">Ou</p>
            <a class="flex justify-center text-md font-semibold mb-6 text-gray-800 text-center underline" href="registrar.php">Criar conta</a>
        </form>
    </div>
</body>
</html>