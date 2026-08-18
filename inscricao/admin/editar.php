<?php
include("../config.php");
session_start();

// Verifica autenticação
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: admin.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$tipo = $_GET['tipo'] ?? 'participante';

if (!$id) {
    header('Location: admin.php');
    exit;
}

try {
    $pdo = getDBConnection();
    
    if ($tipo === 'participante') {
        $stmt = $pdo->prepare("SELECT * FROM participantes WHERE id = ?");
        $stmt->execute([$id]);
        $dados = $stmt->fetch();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM visitantes WHERE id = ?");
        $stmt->execute([$id]);
        $dados = $stmt->fetch();
    }
    
    if (!$dados) {
        header('Location: admin.php');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome_completo = trim($_POST['nome_completo'] ?? '');
        $idade = intval($_POST['idade'] ?? 0);
        $sexo = $_POST['sexo'] ?? '';
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $telefone = trim($_POST['telefone'] ?? '');
        $igreja = trim($_POST['igreja'] ?? '');
        $responsavel = trim($_POST['responsavel'] ?? '');
        $telefone_responsavel = trim($_POST['telefone_responsavel'] ?? '');
        $status_pagamento = $_POST['status_pagamento'] ?? 'pending';
        
        if (empty($nome_completo) || empty($email) || empty($telefone)) {
            $erro = 'Preencha todos os campos obrigatórios';
        } elseif ($idade < 12) {
            $erro = 'Idade mínima: 12 anos';
        } else {
            $stmt = $pdo->prepare("
                UPDATE " . ($tipo === 'participante' ? 'participantes' : 'visitantes') . "
                SET nome_completo = ?, idade = ?, sexo = ?, email = ?, telefone = ?,
                    igreja = ?, responsavel = ?, telefone_responsavel = ?,
                    status_pagamento = ?, updated_at = NOW()
                WHERE id = ?
            ");
            
            $stmt->execute([
                $nome_completo,
                $idade,
                $sexo,
                $email,
                $telefone,
                $igreja,
                $responsavel,
                $telefone_responsavel,
                $status_pagamento,
                $id
            ]);
            
            $mensagem = '✅ Dados atualizados com sucesso!';
            
            if ($tipo === 'participante') {
                $stmt = $pdo->prepare("SELECT * FROM participantes WHERE id = ?");
            } else {
                $stmt = $pdo->prepare("SELECT * FROM visitantes WHERE id = ?");
            }
            $stmt->execute([$id]);
            $dados = $stmt->fetch();
        }
    }
    
} catch (Exception $e) {
    $erro = "Erro: " . $e->getMessage();
}

$status_options = [
    'pending' => '⏳ Pendente',
    'approved' => '✅ Aprovado',
    'rejected' => '❌ Recusado'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Inscrição - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6c63ff;
            --primary-dark: #5a52d5;
            --primary-light: #8b83ff;
            --success: #00c9a7;
            --warning: #ffb444;
            --danger: #ff6b6b;
            --text-primary: #ffffff;
            --text-secondary: rgba(255,255,255,0.7);
            --text-muted: rgba(255,255,255,0.4);
            --border-color: rgba(255,255,255,0.06);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: var(--text-primary);
        }

        .header {
            background: rgba(26, 26, 46, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header .brand .icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .header .brand h1 {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .btn-back {
            padding: 10px 22px;
            background: rgba(108, 99, 255, 0.15);
            color: var(--primary-light);
            border: 1px solid rgba(108, 99, 255, 0.2);
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back:hover {
            background: rgba(108, 99, 255, 0.25);
            transform: translateY(-2px);
        }
        .btn-logout {
            padding: 10px 22px;
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
            border: 1px solid rgba(255, 107, 107, 0.2);
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-logout:hover {
            background: rgba(255, 107, 107, 0.25);
            transform: translateY(-2px);
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 24px 40px;
        }

        .card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 32px;
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card .card-header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }
        .card .card-header h2 {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card .card-header .subtitle {
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 400;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 6px;
            font-size: 14px;
        }
        .form-group label .required {
            color: var(--danger);
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 13px 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        .form-group input::placeholder {
            color: var(--text-muted);
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.1);
            background: rgba(255,255,255,0.08);
        }
        .form-group select option {
            background: #1a1a2e;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .btn-save {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(108, 99, 255, 0.3);
        }
        .btn-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.4s ease;
        }
        .alert-success {
            background: rgba(0, 201, 167, 0.12);
            border: 1px solid rgba(0, 201, 167, 0.2);
            color: var(--success);
        }
        .alert-error {
            background: rgba(255, 107, 107, 0.12);
            border: 1px solid rgba(255, 107, 107, 0.2);
            color: var(--danger);
        }

        .id-display {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 400;
        }

        @media (max-width: 768px) {
            .header { padding: 14px 20px; }
            .header .brand h1 { font-size: 18px; }
            .container { padding: 16px; }
            .card { padding: 20px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
        }

        @media (max-width: 480px) {
            .header .brand h1 { font-size: 16px; }
            .header .brand .icon { width: 36px; height: 36px; font-size: 16px; }
            .btn-back, .btn-logout { padding: 8px 14px; font-size: 13px; }
            .card { padding: 16px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="brand">
            <div class="icon">✏️</div>
            <h1>Editar Inscrição</h1>
        </div>
        <div class="header-actions">
            <a href="admin.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
            <a href="?logout=1" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </header>
    
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>
                    <?php if ($tipo === 'participante'): ?>
                        <i class="fas fa-user" style="color:var(--primary-light);"></i> Participante
                    <?php else: ?>
                        <i class="fas fa-user-friends" style="color:var(--primary-light);"></i> Acompanhante
                    <?php endif; ?>
                    <span class="id-display">#<?php echo $dados['id']; ?></span>
                </h2>
                <div class="subtitle">Edite os dados da inscrição abaixo</div>
            </div>
            
            <?php if (isset($mensagem)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($erro)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $erro; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label><span class="required">*</span> Nome Completo</label>
                    <input type="text" name="nome_completo" value="<?php echo htmlspecialchars($dados['nome_completo']); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><span class="required">*</span> Idade</label>
                        <input type="number" name="idade" value="<?php echo $dados['idade']; ?>" min="12" required>
                    </div>
                    <div class="form-group">
                        <label><span class="required">*</span> Sexo</label>
                        <select name="sexo" required>
                            <option value="Masculino" <?php echo $dados['sexo'] === 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Feminino" <?php echo $dados['sexo'] === 'Feminino' ? 'selected' : ''; ?>>Feminino</option>
                            <option value="Outro" <?php echo $dados['sexo'] === 'Outro' ? 'selected' : ''; ?>>Outro</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><span class="required">*</span> E-mail</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($dados['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><span class="required">*</span> Telefone</label>
                    <input type="tel" name="telefone" value="<?php echo htmlspecialchars($dados['telefone']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Igreja</label>
                    <input type="text" name="igreja" value="<?php echo htmlspecialchars($dados['igreja'] ?? ''); ?>" placeholder="Nome da igreja">
                </div>
                
                <div class="form-group">
                    <label>Responsável</label>
                    <input type="text" name="responsavel" value="<?php echo htmlspecialchars($dados['responsavel'] ?? ''); ?>" placeholder="Nome do responsável">
                </div>
                
                <div class="form-group">
                    <label>Telefone do Responsável</label>
                    <input type="tel" name="telefone_responsavel" value="<?php echo htmlspecialchars($dados['telefone_responsavel'] ?? ''); ?>" placeholder="(00) 00000-0000">
                </div>
                
                <div class="form-group">
                    <label><span class="required">*</span> Status do Pagamento</label>
                    <select name="status_pagamento" required>
                        <?php foreach ($status_options as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo $dados['status_pagamento'] === $key ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Salvar Alterações
                </button>
            </form>
        </div>
    </div>
</body>
</html>