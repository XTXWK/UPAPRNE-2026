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
        
        $stmt = $pdo->prepare("SELECT * FROM visitantes WHERE participante_id = ?");
        $stmt->execute([$id]);
        $visitantes = $stmt->fetchAll();
    } else {
        $stmt = $pdo->prepare("
            SELECT v.*, p.nome_completo as participante_nome 
            FROM visitantes v 
            LEFT JOIN participantes p ON v.participante_id = p.id 
            WHERE v.id = ?
        ");
        $stmt->execute([$id]);
        $dados = $stmt->fetch();
        $visitantes = [];
    }
    
    if (!$dados) {
        header('Location: admin.php');
        exit;
    }
    
    $foto_base64 = '';
    if (!empty($dados['foto'])) {
        $foto_base64 = 'data:image/jpeg;base64,' . base64_encode($dados['foto']);
    }
    
} catch (Exception $e) {
    $erro = "Erro ao carregar dados: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Inscrição - Admin</title>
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
            max-width: 900px;
            margin: 0 auto;
            padding: 24px 40px;
        }

        .card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 32px;
            margin-bottom: 24px;
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        .card .card-header .badge-status {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-status.pending {
            background: rgba(255, 180, 68, 0.15);
            color: var(--warning);
        }
        .badge-status.approved {
            background: rgba(0, 201, 167, 0.15);
            color: var(--success);
        }
        .badge-status.rejected {
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
        }

        .foto-container {
            text-align: center;
            margin-bottom: 24px;
        }
        .foto-container img {
            max-width: 180px;
            max-height: 220px;
            border-radius: 12px;
            border: 3px solid var(--primary);
            box-shadow: 0 8px 30px rgba(108, 99, 255, 0.2);
        }
        .foto-container .no-foto {
            width: 150px;
            height: 180px;
            background: rgba(255,255,255,0.04);
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 56px;
            color: var(--text-muted);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 32px;
        }
        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-item .label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .info-item .value {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-primary);
            margin-top: 4px;
            word-break: break-word;
        }
        .info-item .value .highlight {
            color: var(--primary-light);
        }

        .btn-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }
        .btn-actions .btn {
            padding: 12px 28px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        .btn-actions .btn:hover {
            transform: translateY(-2px);
        }
        .btn-edit {
            background: var(--primary);
            color: #fff;
        }
        .btn-edit:hover {
            background: var(--primary-dark);
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.3);
        }
        .btn-delete {
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
            border: 1px solid rgba(255, 107, 107, 0.2);
        }
        .btn-delete:hover {
            background: rgba(255, 107, 107, 0.25);
        }
        .btn-back-action {
            background: rgba(255,255,255,0.06);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }
        .btn-back-action:hover {
            background: rgba(255,255,255,0.1);
        }

        .visitantes-lista {
            margin-top: 16px;
        }
        .visitante-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        .visitante-item:hover {
            background: rgba(255,255,255,0.06);
        }
        .visitante-item .info .nome {
            font-weight: 600;
            font-size: 15px;
        }
        .visitante-item .info .detalhes {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 2px;
        }
        .visitante-item .status-badge {
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .visitante-item .status-badge.pending {
            background: rgba(255, 180, 68, 0.15);
            color: var(--warning);
        }
        .visitante-item .status-badge.approved {
            background: rgba(0, 201, 167, 0.15);
            color: var(--success);
        }
        .visitante-item .status-badge.rejected {
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
        }
        .visitante-item .btn-link {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .visitante-item .btn-link:hover {
            color: #fff;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-error {
            background: rgba(255, 107, 107, 0.12);
            border: 1px solid rgba(255, 107, 107, 0.2);
            color: var(--danger);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-secondary);
        }

        @media (max-width: 768px) {
            .header { padding: 14px 20px; }
            .header .brand h1 { font-size: 18px; }
            .container { padding: 16px; }
            .card { padding: 20px; }
            .info-grid { grid-template-columns: 1fr; gap: 0; }
            .btn-actions { flex-direction: column; }
            .btn-actions .btn { justify-content: center; }
            .visitante-item { flex-direction: column; gap: 10px; text-align: center; }
            .visitante-item .info { text-align: center; }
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
            <div class="icon">📋</div>
            <h1>Visualizar Inscrição</h1>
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
        <?php if (isset($erro)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h2>
                    <?php if ($tipo === 'participante'): ?>
                        <i class="fas fa-user" style="color:var(--primary-light);"></i> Participante
                    <?php else: ?>
                        <i class="fas fa-user-friends" style="color:var(--primary-light);"></i> Acompanhante
                    <?php endif; ?>
                    <span style="color:var(--text-muted);font-weight:400;font-size:16px;">#<?php echo $dados['id']; ?></span>
                </h2>
                <span class="badge-status <?php echo $dados['status_pagamento']; ?>">
                    <?php 
                        $status_text = [
                            'pending' => '⏳ Pendente',
                            'approved' => '✅ Aprovado',
                            'rejected' => '❌ Recusado'
                        ];
                        echo $status_text[$dados['status_pagamento']] ?? $dados['status_pagamento'];
                    ?>
                </span>
            </div>
            
            <div class="foto-container">
                <?php if (!empty($foto_base64)): ?>
                    <img src="<?php echo $foto_base64; ?>" alt="Foto">
                <?php else: ?>
                    <div class="no-foto">📷</div>
                <?php endif; ?>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Nome Completo</div>
                    <div class="value"><?php echo htmlspecialchars($dados['nome_completo']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Idade</div>
                    <div class="value"><?php echo $dados['idade']; ?> anos</div>
                </div>
                <div class="info-item">
                    <div class="label">Sexo</div>
                    <div class="value"><?php echo htmlspecialchars($dados['sexo']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">E-mail</div>
                    <div class="value"><?php echo htmlspecialchars($dados['email']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Telefone</div>
                    <div class="value"><?php echo htmlspecialchars($dados['telefone']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Valor</div>
                    <div class="value"><span class="highlight">R$ <?php echo number_format($dados['valor'] ?? 0, 2, ',', '.'); ?></span></div>
                </div>
                <?php if (!empty($dados['igreja'])): ?>
                <div class="info-item">
                    <div class="label">Igreja</div>
                    <div class="value"><?php echo htmlspecialchars($dados['igreja']); ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['endereco'])): ?>
                <div class="info-item">
                    <div class="label">Endereço</div>
                    <div class="value"><?php echo htmlspecialchars($dados['endereco']); ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['cidade'])): ?>
                <div class="info-item">
                    <div class="label">Cidade</div>
                    <div class="value"><?php echo htmlspecialchars($dados['cidade']); ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['estado'])): ?>
                <div class="info-item">
                    <div class="label">Estado</div>
                    <div class="value"><?php echo htmlspecialchars($dados['estado']); ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['responsavel'])): ?>
                <div class="info-item">
                    <div class="label">Responsável</div>
                    <div class="value"><?php echo htmlspecialchars($dados['responsavel']); ?></div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['telefone_responsavel'])): ?>
                <div class="info-item">
                    <div class="label">Telefone do Responsável</div>
                    <div class="value"><?php echo htmlspecialchars($dados['telefone_responsavel']); ?></div>
                </div>
                <?php endif; ?>
                <div class="info-item">
                    <div class="label">Data de Inscrição</div>
                    <div class="value"><?php echo date('d/m/Y \à\s H:i', strtotime($dados['created_at'])); ?></div>
                </div>
                <?php if (!empty($dados['updated_at'])): ?>
                <div class="info-item">
                    <div class="label">Última Atualização</div>
                    <div class="value"><?php echo date('d/m/Y \à\s H:i', strtotime($dados['updated_at'])); ?></div>
                </div>
                <?php endif; ?>
                <?php if ($tipo === 'participante' && isset($dados['tem_visitante']) && $dados['tem_visitante'] == 1): ?>
                <div class="info-item" style="grid-column: span 2;">
                    <div class="label">💡 Desconto Aplicado</div>
                    <div class="value" style="color:var(--success);">
                        <i class="fas fa-gift"></i> Este participante possui um acompanhante. 
                        Valor original: <span style="color:var(--text-muted);">R$ <?php echo number_format($dados['valor_original'] ?? 1.00, 2, ',', '.'); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($dados['external_reference'])): ?>
                <div class="info-item" style="grid-column: span 2;">
                    <div class="label">Referência do Pagamento</div>
                    <div class="value" style="font-size:13px;font-family:monospace;color:var(--text-secondary);">
                        <?php echo htmlspecialchars($dados['external_reference']); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="btn-actions">
                <a href="editar.php?id=<?php echo $dados['id']; ?>&tipo=<?php echo $tipo; ?>" class="btn btn-edit">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <button onclick="excluir(<?php echo $dados['id']; ?>, '<?php echo $tipo; ?>')" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Excluir
                </button>
                <a href="admin.php" class="btn btn-back-action">
                    <i class="fas fa-arrow-left"></i> Voltar para lista
                </a>
            </div>
        </div>
        
        <?php if ($tipo === 'participante' && !empty($visitantes)): ?>
        <div class="card">
            <div class="section-title">
                <i class="fas fa-users" style="color:var(--primary-light);"></i> Acompanhantes
            </div>
            <div class="visitantes-lista">
                <?php foreach ($visitantes as $v): ?>
                    <div class="visitante-item">
                        <div class="info">
                            <div class="nome"><?php echo htmlspecialchars($v['nome_completo']); ?></div>
                            <div class="detalhes">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($v['email']); ?> &bull;
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($v['telefone']); ?>
                                <?php if (!empty($v['igreja'])): ?>
                                    &bull; <i class="fas fa-church"></i> <?php echo htmlspecialchars($v['igreja']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="display:flex;gap:12px;align-items:center;">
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
                            <a href="visualizar.php?id=<?php echo $v['id']; ?>&tipo=visitante" class="btn-link">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        function excluir(id, tipo) {
            if (confirm('Tem certeza que deseja excluir esta inscrição?')) {
                window.location.href = 'admin.php?action=excluir&id=' + id + '&tipo=' + tipo;
            }
        }
    </script>
</body>
</html>