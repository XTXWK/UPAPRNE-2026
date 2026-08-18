<?php
include("../config.php");

// Verifica se o usuário está autenticado
session_start();

// Credenciais simples (você pode mudar)
$ADMIN_USER = 'admin';
$ADMIN_PASS = 'congresso2024';

// Processa login
if (isset($_POST['login'])) {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    
    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION['admin_logged'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = 'Usuário ou senha inválidos!';
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Verifica autenticação
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    // Mostra formulário de login
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Admin</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .login-box {
                background: rgba(255,255,255,0.05);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255,255,255,0.1);
                padding: 50px 45px;
                border-radius: 24px;
                max-width: 420px;
                width: 100%;
                box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            }
            .login-box .logo {
                text-align: center;
                margin-bottom: 10px;
            }
            .login-box .logo span {
                font-size: 48px;
            }
            .login-box h1 {
                color: #fff;
                text-align: center;
                font-size: 28px;
                font-weight: 700;
                margin-bottom: 8px;
            }
            .login-box .subtitle {
                color: rgba(255,255,255,0.6);
                text-align: center;
                font-size: 14px;
                margin-bottom: 30px;
            }
            .form-group {
                margin-bottom: 20px;
            }
            .form-group label {
                display: block;
                font-weight: 500;
                color: rgba(255,255,255,0.8);
                margin-bottom: 6px;
                font-size: 14px;
            }
            .form-group input {
                width: 100%;
                padding: 14px 18px;
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.15);
                border-radius: 12px;
                font-size: 15px;
                color: #fff;
                transition: all 0.3s;
                font-family: 'Inter', sans-serif;
            }
            .form-group input::placeholder {
                color: rgba(255,255,255,0.3);
            }
            .form-group input:focus {
                outline: none;
                border-color: #6c63ff;
                background: rgba(255,255,255,0.12);
                box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.15);
            }
            .btn-login {
                width: 100%;
                padding: 16px;
                background: linear-gradient(135deg, #6c63ff, #8b83ff);
                color: #fff;
                border: none;
                border-radius: 12px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
                font-family: 'Inter', sans-serif;
            }
            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 30px rgba(108, 99, 255, 0.4);
            }
            .error {
                background: rgba(255, 0, 0, 0.15);
                border: 1px solid rgba(255, 0, 0, 0.2);
                color: #ff6b6b;
                padding: 12px 16px;
                border-radius: 10px;
                margin-bottom: 20px;
                text-align: center;
                font-size: 14px;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <div class="logo"><span>🔐</span></div>
            <h1>Painel Admin</h1>
            <p class="subtitle">Faça login para gerenciar as inscrições</p>
            
            <?php if (isset($login_error)): ?>
                <div class="error"><?php echo $login_error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Usuário</label>
                    <input type="text" name="username" placeholder="Digite seu usuário" required>
                </div>
                <div class="form-group">
                    <label>Senha</label>
                    <input type="password" name="password" placeholder="Digite sua senha" required>
                </div>
                <button type="submit" name="login" class="btn-login">Entrar</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Se chegou aqui, está autenticado
// Processa ações (aprovar, reprovar, excluir)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    $tipo = $_GET['tipo'] ?? 'participante';
    
    try {
        $pdo = getDBConnection();
        $tabela = ($tipo === 'participante') ? 'participantes' : 'visitantes';
        
        if ($action === 'aprovar') {
            $stmt = $pdo->prepare("UPDATE $tabela SET status_pagamento = 'approved', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($tipo === 'participante') {
                $stmt = $pdo->prepare("UPDATE visitantes SET status_pagamento = 'approved', updated_at = NOW() WHERE participante_id = ?");
                $stmt->execute([$id]);
            }
            
            $mensagem = "✅ Inscrição aprovada com sucesso!";
        } elseif ($action === 'reprovar') {
            $stmt = $pdo->prepare("UPDATE $tabela SET status_pagamento = 'rejected', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($tipo === 'participante') {
                $stmt = $pdo->prepare("UPDATE visitantes SET status_pagamento = 'rejected', updated_at = NOW() WHERE participante_id = ?");
                $stmt->execute([$id]);
            }
            
            $mensagem = "❌ Inscrição reprovada!";
        } elseif ($action === 'excluir') {
            $stmt = $pdo->prepare("DELETE FROM $tabela WHERE id = ?");
            $stmt->execute([$id]);
            $mensagem = "🗑️ Inscrição excluída!";
        }
    } catch (Exception $e) {
        $erro = "Erro ao processar ação: " . $e->getMessage();
    }
}

// Busca parâmetros de filtro
$status_filter = $_GET['status'] ?? 'todos';
$search = $_GET['search'] ?? '';
$page = intval($_GET['page'] ?? 1);
$limit = 15;
$offset = ($page - 1) * $limit;

try {
    $pdo = getDBConnection();
    
    // Monta a query com filtros para participantes
    $where = [];
    $params = [];
    
    if ($status_filter !== 'todos') {
        $where[] = "status_pagamento = ?";
        $params[] = $status_filter;
    }
    
    if (!empty($search)) {
        $where[] = "(nome_completo LIKE ? OR email LIKE ? OR telefone LIKE ?)";
        $search_param = "%$search%";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    $where_clause = empty($where) ? "" : "WHERE " . implode(" AND ", $where);
    
    // Conta total de participantes
    $count_query = "SELECT COUNT(*) as total FROM participantes $where_clause";
    $stmt = $pdo->prepare($count_query);
    $stmt->execute($params);
    $total_participantes = $stmt->fetch()['total'];
    $total_paginas = ceil($total_participantes / $limit);
    
    // Busca os participantes
    $query = "SELECT * FROM participantes $where_clause ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $participantes = $stmt->fetchAll();
    
    // Busca visitantes
    $where_visitante = [];
    $params_visitante = [];
    
    if ($status_filter !== 'todos') {
        $where_visitante[] = "status_pagamento = ?";
        $params_visitante[] = $status_filter;
    }
    
    if (!empty($search)) {
        $where_visitante[] = "(nome_completo LIKE ? OR email LIKE ? OR telefone LIKE ?)";
        $search_param = "%$search%";
        $params_visitante[] = $search_param;
        $params_visitante[] = $search_param;
        $params_visitante[] = $search_param;
    }
    
    $where_clause_visitante = empty($where_visitante) ? "" : "WHERE " . implode(" AND ", $where_visitante);
    $query_visitante = "SELECT * FROM visitantes $where_clause_visitante ORDER BY id DESC LIMIT 20";
    $stmt = $pdo->prepare($query_visitante);
    $stmt->execute($params_visitante);
    $visitantes = $stmt->fetchAll();
    
    // Estatísticas - Participantes
    $stats = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_pagamento = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_pagamento = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status_pagamento = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status_pagamento = 'approved' THEN valor ELSE 0 END) as total_arrecadado
        FROM participantes
    ")->fetch();
    
    // Estatísticas - Visitantes
    $stats_visitantes = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status_pagamento = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_pagamento = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status_pagamento = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status_pagamento = 'approved' THEN valor ELSE 0 END) as total_arrecadado
        FROM visitantes
    ")->fetch();
    
    // Total geral arrecadado
    $total_arrecadado = ($stats['total_arrecadado'] ?? 0) + ($stats_visitantes['total_arrecadado'] ?? 0);
    
} catch (Exception $e) {
    $erro = "Erro ao carregar dados: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gerenciar Inscrições</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6c63ff;
            --primary-dark: #5a52d5;
            --primary-light: #8b83ff;
            --secondary: #ff6584;
            --success: #00c9a7;
            --warning: #ffb444;
            --danger: #ff6b6b;
            --dark: #1a1a2e;
            --dark-card: #16213e;
            --text-primary: #ffffff;
            --text-secondary: rgba(255,255,255,0.7);
            --text-muted: rgba(255,255,255,0.4);
            --border-color: rgba(255,255,255,0.06);
            --shadow: 0 10px 40px rgba(0,0,0,0.3);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0f0c29;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-light);
        }

        /* Header */
        .header {
            background: rgba(26, 26, 46, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
        .header .brand h1 span {
            -webkit-text-fill-color: #fff;
        }
        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .header-actions .user {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.06);
            border-radius: 10px;
            color: var(--text-secondary);
            font-size: 14px;
        }
        .header-actions .user .avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #fff;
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
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-logout:hover {
            background: rgba(255, 107, 107, 0.25);
            transform: translateY(-2px);
        }

        /* Container */
        .container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px 40px;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 20px 24px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: var(--radius) var(--radius) 0 0;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255,255,255,0.1);
            box-shadow: var(--shadow);
        }
        .stat-card .stat-icon {
            font-size: 20px;
            margin-bottom: 8px;
            opacity: 0.8;
        }
        .stat-card .number {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .stat-card .label {
            color: var(--text-secondary);
            font-size: 13px;
            margin-top: 4px;
            font-weight: 500;
        }
        .stat-card.total .number { color: var(--primary-light); }
        .stat-card.total::before { background: var(--primary); }
        .stat-card.pending .number { color: var(--warning); }
        .stat-card.pending::before { background: var(--warning); }
        .stat-card.approved .number { color: var(--success); }
        .stat-card.approved::before { background: var(--success); }
        .stat-card.rejected .number { color: var(--danger); }
        .stat-card.rejected::before { background: var(--danger); }
        .stat-card.visitantes .number { color: #a855f7; }
        .stat-card.visitantes::before { background: #a855f7; }
        .stat-card.revenue .number { color: #fbbf24; }
        .stat-card.revenue::before { background: #fbbf24; }
        .stat-card .number .currency {
            font-size: 16px;
            font-weight: 600;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 4px;
            background: rgba(255,255,255,0.04);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 24px;
            border: 1px solid var(--border-color);
        }
        .tabs .tab {
            padding: 12px 28px;
            border-radius: 10px;
            border: none;
            background: transparent;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            color: var(--text-secondary);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tabs .tab:hover {
            color: var(--text-primary);
            background: rgba(255,255,255,0.05);
        }
        .tabs .tab.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        }
        .tabs .tab .badge {
            background: rgba(255,255,255,0.15);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .tabs .tab.active .badge {
            background: rgba(255,255,255,0.2);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Filtros */
        .filters {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .filters select, .filters input {
            padding: 10px 16px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 14px;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            min-width: 160px;
        }
        .filters select option {
            background: var(--dark);
        }
        .filters select:focus, .filters input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.1);
        }
        .filters input::placeholder {
            color: var(--text-muted);
        }
        .filters .btn-filter {
            padding: 10px 24px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .filters .btn-filter:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.3);
        }
        .filters .btn-clear {
            padding: 10px 20px;
            background: rgba(255,255,255,0.06);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            font-size: 14px;
        }
        .filters .btn-clear:hover {
            background: rgba(255,255,255,0.1);
            color: var(--text-primary);
        }

        /* Tabela */
        .table-container {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            overflow: hidden;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        table thead {
            background: rgba(255,255,255,0.03);
        }
        table th {
            padding: 14px 18px;
            text-align: left;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }
        table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: var(--text-primary);
        }
        table tr:last-child td {
            border-bottom: none;
        }
        table tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        .status-badge.pending {
            background: rgba(255, 180, 68, 0.15);
            color: var(--warning);
        }
        .status-badge.approved {
            background: rgba(0, 201, 167, 0.15);
            color: var(--success);
        }
        .status-badge.rejected {
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
        }

        .badge-visitante {
            background: rgba(168, 85, 247, 0.15);
            color: #a855f7;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .actions {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }
        .actions .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(255,255,255,0.06);
            color: var(--text-secondary);
        }
        .actions .btn:hover {
            transform: translateY(-2px);
        }
        .actions .btn-view:hover {
            background: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
        }
        .actions .btn-edit:hover {
            background: rgba(108, 99, 255, 0.2);
            color: var(--primary-light);
        }
        .actions .btn-approve:hover {
            background: rgba(0, 201, 167, 0.2);
            color: var(--success);
        }
        .actions .btn-reject:hover {
            background: rgba(255, 107, 107, 0.2);
            color: var(--danger);
        }
        .actions .btn-delete:hover {
            background: rgba(255, 107, 107, 0.2);
            color: var(--danger);
        }

        /* Paginação */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 6px;
            padding: 16px;
            flex-wrap: wrap;
            border-top: 1px solid var(--border-color);
        }
        .pagination a, .pagination span {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-secondary);
            background: rgba(255,255,255,0.04);
            transition: var(--transition);
            font-size: 14px;
            font-weight: 500;
        }
        .pagination a:hover {
            background: var(--primary);
            color: #fff;
        }
        .pagination .active {
            background: var(--primary);
            color: #fff;
        }

        /* Mensagens */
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

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-secondary);
        }
        .empty-state .icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .empty-state h3 {
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        /* Responsivo */
        @media (max-width: 1024px) {
            .container { padding: 20px; }
            .header { padding: 14px 20px; }
        }

        @media (max-width: 768px) {
            .header .brand h1 { font-size: 18px; }
            .header-actions .user span { display: none; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .filters { flex-direction: column; align-items: stretch; }
            .filters select, .filters input { min-width: auto; }
            .tabs .tab { padding: 10px 16px; font-size: 13px; }
            .tabs .tab .badge { display: none; }
            .actions { flex-wrap: wrap; }
            table { font-size: 13px; }
            table th, table td { padding: 10px 12px; }
        }

        @media (max-width: 480px) {
            .stats { grid-template-columns: 1fr; }
            .container { padding: 12px; }
            .header { padding: 12px 16px; }
            .header .brand h1 { font-size: 16px; }
            .header .brand .icon { width: 36px; height: 36px; font-size: 16px; }
            .btn-logout { padding: 8px 14px; font-size: 13px; }
            .tabs .tab { padding: 8px 12px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="brand">
            <div class="icon">📋</div>
            <h1><span>Admin</span> • Congresso</h1>
        </div>
        <div class="header-actions">
            <div class="user">
                <div class="avatar">👤</div>
                <span><?php echo $ADMIN_USER; ?></span>
            </div>
            <a href="?logout=1" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </header>
    
    <div class="container">
        <!-- Mensagens -->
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
        
        <!-- Estatísticas -->
        <div class="stats">
            <div class="stat-card total">
                <div class="stat-icon">📊</div>
                <div class="number"><?php echo $stats['total'] ?? 0; ?></div>
                <div class="label">Total Participantes</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-icon">⏳</div>
                <div class="number"><?php echo $stats['pending'] ?? 0; ?></div>
                <div class="label">Pendentes</div>
            </div>
            <div class="stat-card approved">
                <div class="stat-icon">✅</div>
                <div class="number"><?php echo $stats['approved'] ?? 0; ?></div>
                <div class="label">Aprovados</div>
            </div>
            <div class="stat-card rejected">
                <div class="stat-icon">❌</div>
                <div class="number"><?php echo $stats['rejected'] ?? 0; ?></div>
                <div class="label">Recusados</div>
            </div>
            <div class="stat-card visitantes">
                <div class="stat-icon">👥</div>
                <div class="number"><?php echo $stats_visitantes['total'] ?? 0; ?></div>
                <div class="label">Acompanhantes</div>
            </div>
            <div class="stat-card revenue">
                <div class="stat-icon">💰</div>
                <div class="number">
                    <span class="currency">R$</span> <?php echo number_format($total_arrecadado, 2, ',', '.'); ?>
                </div>
                <div class="label">Total Arrecadado</div>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="filters">
            <select id="statusFilter" onchange="aplicarFiltros()">
                <option value="todos" <?php echo $status_filter === 'todos' ? 'selected' : ''; ?>>Todos os status</option>
                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>⏳ Pendente</option>
                <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>✅ Aprovado</option>
                <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>❌ Recusado</option>
            </select>
            <input type="text" id="searchInput" placeholder="🔍 Buscar por nome, email ou telefone..." 
                   value="<?php echo htmlspecialchars($search); ?>" onkeyup="if(event.key==='Enter') aplicarFiltros()">
            <button class="btn-filter" onclick="aplicarFiltros()">
                <i class="fas fa-search"></i> Filtrar
            </button>
            <button class="btn-clear" onclick="limparFiltros()">
                <i class="fas fa-times"></i> Limpar
            </button>
        </div>
        
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="mostrarTab('participantes')">
                <i class="fas fa-user"></i> Participantes
                <span class="badge"><?php echo $stats['total'] ?? 0; ?></span>
            </button>
            <button class="tab" onclick="mostrarTab('visitantes')">
                <i class="fas fa-users"></i> Acompanhantes
                <span class="badge"><?php echo $stats_visitantes['total'] ?? 0; ?></span>
            </button>
        </div>
        
        <!-- Tab Participantes -->
        <div class="tab-content active" id="tab-participantes">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Igreja</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Acompanhante</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($participantes)): ?>
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <div class="icon">📭</div>
                                        <h3>Nenhum participante encontrado</h3>
                                        <p>Não há inscrições para exibir com os filtros atuais.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($participantes as $p): ?>
                                <tr>
                                    <td><strong>#<?php echo $p['id']; ?></strong></td>
                                    <td><strong><?php echo htmlspecialchars($p['nome_completo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p['email']); ?></td>
                                    <td><?php echo htmlspecialchars($p['telefone']); ?></td>
                                    <td><?php echo htmlspecialchars($p['igreja'] ?: '-'); ?></td>
                                    <td>R$ <?php echo number_format($p['valor'] ?? 0, 2, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $p['status_pagamento']; ?>">
                                            <?php 
                                                $status_text = [
                                                    'pending' => '⏳ Pendente',
                                                    'approved' => '✅ Aprovado',
                                                    'rejected' => '❌ Recusado'
                                                ];
                                                echo $status_text[$p['status_pagamento']] ?? $p['status_pagamento'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($p['tem_visitante'] == 1): ?>
                                            <span class="badge-visitante">
                                                <i class="fas fa-user-plus"></i> Sim
                                            </span>
                                        <?php else: ?>
                                            <span style="color:var(--text-muted);">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="visualizar.php?id=<?php echo $p['id']; ?>&tipo=participante" class="btn btn-view" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="editar.php?id=<?php echo $p['id']; ?>&tipo=participante" class="btn btn-edit" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($p['status_pagamento'] === 'pending'): ?>
                                                <button onclick="acaoAdmin(<?php echo $p['id']; ?>, 'aprovar', 'participante')" class="btn btn-approve" title="Aprovar">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button onclick="acaoAdmin(<?php echo $p['id']; ?>, 'reprovar', 'participante')" class="btn btn-reject" title="Recusar">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button onclick="if(confirm('Tem certeza que deseja excluir esta inscrição?')) acaoAdmin(<?php echo $p['id']; ?>, 'excluir', 'participante')" class="btn btn-delete" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <!-- Paginação -->
                <?php if ($total_paginas > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_paginas): ?>
                            <a href="?page=<?php echo $page+1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Tab Visitantes -->
        <div class="tab-content" id="tab-visitantes">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                            <th>Igreja</th>
                            <th>Participante</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($visitantes)): ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="icon">📭</div>
                                        <h3>Nenhum acompanhante encontrado</h3>
                                        <p>Não há acompanhantes cadastrados com os filtros atuais.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($visitantes as $v): ?>
                                <tr>
                                    <td><strong>#<?php echo $v['id']; ?></strong></td>
                                    <td><strong><?php echo htmlspecialchars($v['nome_completo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($v['email']); ?></td>
                                    <td><?php echo htmlspecialchars($v['telefone']); ?></td>
                                    <td><?php echo htmlspecialchars($v['igreja'] ?: '-'); ?></td>
                                    <td>
                                        <?php if (!empty($v['participante_id'])): ?>
                                            <a href="visualizar.php?id=<?php echo $v['participante_id']; ?>&tipo=participante" style="color:var(--primary-light);text-decoration:none;">
                                                #<?php echo $v['participante_id']; ?>
                                            </a>
                                        <?php else: ?>
                                            <span style="color:var(--text-muted);">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $v['status_pagamento']; ?>">
                                            <?php 
                                                $status_text = [
                                                    'pending' => '⏳ Pendente',
                                                    'approved' => '✅ Aprovado',
                                                    'rejected' => '❌ Recusado'
                                                ];
                                                echo $status_text[$v['status_pagamento']] ?? $v['status_pagamento'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="visualizar.php?id=<?php echo $v['id']; ?>&tipo=visitante" class="btn btn-view" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="editar.php?id=<?php echo $v['id']; ?>&tipo=visitante" class="btn btn-edit" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($v['status_pagamento'] === 'pending'): ?>
                                                <button onclick="acaoAdmin(<?php echo $v['id']; ?>, 'aprovar', 'visitante')" class="btn btn-approve" title="Aprovar">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button onclick="acaoAdmin(<?php echo $v['id']; ?>, 'reprovar', 'visitante')" class="btn btn-reject" title="Recusar">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button onclick="if(confirm('Tem certeza que deseja excluir esta inscrição?')) acaoAdmin(<?php echo $v['id']; ?>, 'excluir', 'visitante')" class="btn btn-delete" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        function aplicarFiltros() {
            const status = document.getElementById('statusFilter').value;
            const search = document.getElementById('searchInput').value;
            window.location.href = '?status=' + encodeURIComponent(status) + '&search=' + encodeURIComponent(search) + '&page=1';
        }
        
        function limparFiltros() {
            document.getElementById('statusFilter').value = 'todos';
            document.getElementById('searchInput').value = '';
            aplicarFiltros();
        }
        
        function acaoAdmin(id, action, tipo) {
            const confirmMsg = 'Tem certeza que deseja ' + action + ' esta inscrição?';
            if (confirm(confirmMsg)) {
                window.location.href = '?action=' + action + '&id=' + id + '&tipo=' + tipo + 
                    '&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $page; ?>';
            }
        }
        
        function mostrarTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tabs .tab').forEach(el => el.classList.remove('active'));
            
            document.getElementById('tab-' + tab).classList.add('active');
            
            document.querySelectorAll('.tabs .tab').forEach(el => {
                if (el.textContent.toLowerCase().includes(tab === 'participantes' ? 'participante' : 'acompanhante')) {
                    el.classList.add('active');
                }
            });
        }
    </script>
</body>
</html>