<?php
include("config.php");

$ref = $_GET['ref'] ?? null;

if (!$ref) {
    header('Location: index.html');
    exit;
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM participantes WHERE external_reference = ?");
    $stmt->execute([$ref]);
    $participante = $stmt->fetch();
    
    if (!$participante || $participante['status_pagamento'] !== 'approved') {
        header('Location: index.html');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.html');
    exit;
}

// Buscar visitantes deste participante
$visitantes = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM visitantes WHERE participante_id = ? ORDER BY id ASC");
    $stmt->execute([$participante['id']]);
    $visitantes = $stmt->fetchAll();
} catch (Exception $e) {
    // Ignora erro se a tabela não existir
}

// Se houver foto, converte para base64 para exibir
$foto_base64 = '';
if (!empty($participante['foto'])) {
    $foto_base64 = 'data:image/jpeg;base64,' . base64_encode($participante['foto']);
}

// Número do WhatsApp (coloque o número da igreja/organizador)
$whatsapp_number = '5527998973301';
$whatsapp_message = urlencode("Olá! Acabei de me inscrever no Congresso. Meu nome é " . $participante['nome_completo'] . ". Aguardo mais informações!");
$whatsapp_link = "https://wa.me/{$whatsapp_number}?text={$whatsapp_message}";

// Verifica se já pode adicionar visitante
$pode_adicionar_visitante = ($participante['tem_visitante'] == 0 && $participante['desconto_aplicado'] == 0);

// Calcula o valor total pago
$valor_total_pago = $participante['valor'];
if ($participante['tem_visitante'] == 1) {
    $valor_total_pago += VALOR_VISITANTE; // + R$ 100,00
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição Confirmada - Congresso</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        /* ===== RESET E VARIÁVEIS ===== */
        :root {
            --azul-profundo: #014264;
            --azul-vivo: #1e6b9e;
            --dourado: #f5b81b;
            --amarelo-suave: #f9e57c;
            --branco: #ffffff;
            --cinza-claro: #f8faff;
            --bg: #f0f5ff;
            --text: #0a1a3a;
            --muted: #4a6a8f;
            --card: #ffffff;
            --success: #28a745;
            --danger: #dc3545;
            --shadow: 0 20px 40px rgba(1, 66, 100, 0.15);
            --radius: 16px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            padding-top: 80px;
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 0.6rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(1, 66, 100, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 2px solid rgba(245, 184, 27, 0.2);
            z-index: 999;
            transition: all 0.3s ease;
        }
        .nav.scrolled {
            background: rgba(1, 66, 100, 0.95);
            box-shadow: 0 8px 28px rgba(0,0,0,0.25);
        }
        .nav .wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .brand .logo {
            height: 44px;
            width: auto;
            background: #014264;
            border-radius: 8px;
            padding: 4px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            min-width: 44px;
            text-decoration: none;
        }
        .brand .logo span {
            color: var(--dourado);
        }
        .nav ul {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }
        .nav ul li a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: 0.25s;
            position: relative;
        }
        .nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 0%;
            height: 2.5px;
            background: var(--dourado);
            transition: 0.3s;
            box-shadow: 0 0 12px var(--dourado);
        }
        .nav ul li a:hover {
            color: var(--branco);
        }
        .nav ul li a:hover::after {
            width: 100%;
        }
        .btn-nav {
            background: var(--dourado);
            color: var(--azul-profundo);
            padding: 0.5rem 1.6rem;
            border-radius: 40px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 4px 14px rgba(245, 184, 27, 0.4);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-nav:hover {
            transform: scale(1.05);
            background: #fcd34d;
            box-shadow: 0 6px 40px rgba(245, 184, 27, 0.9);
            color: #0a1a3a;
        }
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px 0;
            z-index: 1000;
        }
        .menu-toggle span {
            display: block;
            width: 28px;
            height: 3px;
            background: var(--branco);
            border-radius: 4px;
            transition: 0.3s;
        }
        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px,6px);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px,-6px);
        }

        @media (max-width: 850px) {
            .nav { padding: 0.6rem 1.2rem; }
            .menu-toggle { display: flex; order: 3; margin-left: 0.5rem; }
            .nav ul {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                flex-direction: column;
                background: rgba(1,66,100,0.98);
                backdrop-filter: blur(12px);
                padding: 1.5rem 0 2rem;
                gap: 1.2rem;
                clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
                transition: clip-path 0.4s ease;
                border-bottom: 2px solid var(--dourado);
                z-index: 999;
                align-items: center;
            }
            .nav ul.open {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
            }
            .nav ul li a { font-size: 1.1rem; padding: 0.2rem 0; }
            .brand .logo { height: 36px; }
            .brand .logo span { font-size: 16px; }
        }

        /* ===== CONTAINER PRINCIPAL ===== */
        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
        }

        /* ===== CARD DE SUCESSO ===== */
        .card-success {
            background: var(--card);
            border-radius: var(--radius);
            padding: 50px 40px;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.6s ease;
        }
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .card-success::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--azul-profundo), var(--dourado), var(--azul-profundo));
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* ===== ÍCONE ===== */
        .icon-container {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 25px;
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 0 40px rgba(40, 167, 69, 0.3);
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 40px rgba(40, 167, 69, 0.3); }
            50% { transform: scale(1.05); box-shadow: 0 0 60px rgba(40, 167, 69, 0.5); }
        }
        .icon-container .icon {
            font-size: 50px;
        }

        /* ===== TÍTULOS ===== */
        h1 {
            color: var(--azul-profundo);
            margin-bottom: 8px;
            font-size: 30px;
        }
        .subtitle {
            color: var(--muted);
            margin-bottom: 25px;
            font-size: 16px;
        }

        /* ===== FOTO DO PARTICIPANTE ===== */
        .foto-participante {
            width: 120px;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            border: 4px solid var(--dourado);
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .foto-participante img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ===== INFO BOX ===== */
        .info-box {
            background: var(--cinza-claro);
            border-radius: 12px;
            padding: 24px 28px;
            text-align: left;
            margin: 20px 0;
            border: 1px solid #e6e9ff;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e6e9ff;
            align-items: center;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-item .label {
            color: var(--muted);
            font-weight: 500;
            font-size: 14px;
        }
        .info-item .value {
            color: var(--text);
            font-weight: 600;
            font-size: 15px;
            text-align: right;
            word-break: break-word;
            max-width: 60%;
        }
        .info-item .value.status {
            color: var(--success);
        }
        .info-item .value.desconto {
            color: var(--dourado);
        }

        /* ===== BADGE ===== */
        .badge-success {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #d4edda;
            color: #155724;
            padding: 4px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        .badge-info {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #cce5ff;
            color: #004085;
            padding: 4px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        /* ===== MENSAGEM ===== */
        .mensagem {
            color: var(--muted);
            font-size: 14px;
            margin: 15px 0 28px;
            padding: 14px 18px;
            background: #f8f9ff;
            border-radius: 8px;
            border-left: 4px solid var(--dourado);
            text-align: left;
        }
        .mensagem strong {
            color: var(--azul-profundo);
        }

        /* ===== VISITANTES ===== */
        .visitantes-section {
            margin: 20px 0;
            text-align: left;
        }
        .visitantes-section h3 {
            color: var(--azul-profundo);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .visitante-card {
            background: var(--cinza-claro);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 10px;
            border: 1px solid #e6e9ff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .visitante-card .info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .visitante-card .info .nome {
            font-weight: 600;
            color: var(--text);
        }
        .visitante-card .info .detalhes {
            font-size: 13px;
            color: var(--muted);
        }
        .visitante-card .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .visitante-card .status-badge.approved {
            background: #d4edda;
            color: #155724;
        }
        .visitante-card .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }

        /* ===== BOTÃO ADICIONAR VISITANTE ===== */
        .btn-add-visitante {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }
        .btn-add-visitante:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        .btn-add-visitante:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* ===== FORMULÁRIO VISITANTE (OCULTO) ===== */
        .form-visitante {
            display: none;
            background: var(--cinza-claro);
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
            border: 2px dashed var(--dourado);
            animation: fadeUp 0.4s ease;
        }
        .form-visitante.visible {
            display: block;
        }
        .form-visitante .form-group {
            margin-bottom: 15px;
        }
        .form-visitante label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 14px;
        }
        .form-visitante input, .form-visitante select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dde2ff;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: white;
        }
        .form-visitante input:focus, .form-visitante select:focus {
            outline: none;
            border-color: var(--azul-profundo);
            box-shadow: 0 0 0 3px rgba(1,66,100,0.1);
        }
        .form-visitante .row {
            display: flex;
            gap: 15px;
        }
        .form-visitante .row .col {
            flex: 1;
        }
        .form-visitante .btn-salvar-visitante {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--azul-profundo), #012c42);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .form-visitante .btn-salvar-visitante:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(1,66,100,0.3);
        }
        .form-visitante .btn-salvar-visitante:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .form-visitante .btn-cancelar-visitante {
            width: 100%;
            padding: 14px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .form-visitante .btn-cancelar-visitante:hover {
            background: #c0392b;
        }
        .form-visitante .upload-area {
            border: 2px dashed #dde2ff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        .form-visitante .upload-area:hover {
            border-color: var(--azul-profundo);
            background: #f0f4ff;
        }
        .form-visitante .upload-area.dragover {
            border-color: var(--azul-profundo);
            background: #e8edff;
        }
        .form-visitante .upload-area .icon {
            font-size: 32px;
        }
        .form-visitante .upload-area .text {
            color: #666;
            font-size: 13px;
        }
        .form-visitante .upload-area .text strong {
            color: var(--azul-profundo);
        }
        .form-visitante #preview-visitante {
            max-width: 120px;
            max-height: 160px;
            margin-top: 10px;
            border-radius: 8px;
            display: none;
        }
        .form-visitante .desconto-info {
            background: #fff3cd;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: #856404;
            font-size: 14px;
            border-left: 4px solid var(--dourado);
        }

        /* ===== BOTÕES ===== */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-group .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-group .btn:hover {
            transform: translateY(-3px);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--azul-profundo), #012c42);
            color: var(--branco);
            box-shadow: 0 8px 25px rgba(1, 66, 100, 0.3);
        }
        .btn-primary:hover {
            box-shadow: 0 12px 35px rgba(1, 66, 100, 0.4);
        }
        .btn-whatsapp {
            background: #25D366;
            color: #fff;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
        }
        .btn-whatsapp:hover {
            background: #1da851;
            box-shadow: 0 12px 35px rgba(37, 211, 102, 0.5);
        }

        /* ===== CONFETTI ===== */
        .confetti-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: -1;
        }
        .confetti {
            position: absolute;
            font-size: 16px;
            animation: confettiFall linear infinite;
            opacity: 0.7;
        }
        @keyframes confettiFall {
            0% {
                transform: translateY(-10vh) rotate(0deg) scale(1);
                opacity: 0.8;
            }
            100% {
                transform: translateY(110vh) rotate(720deg) scale(0.5);
                opacity: 0;
            }
        }

        /* ===== TOTAL PAGO ===== */
        .total-pago {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 10px;
            text-align: center;
            font-weight: 600;
            color: #155724;
        }
        .total-pago .destaque {
            color: var(--azul-profundo);
            font-weight: 700;
        }

        /* ===== RESPONSIVO ===== */
        @media (max-width: 768px) {
            .card-success { padding: 35px 25px; }
            h1 { font-size: 26px; }
            .info-item { flex-direction: column; align-items: flex-start; gap: 4px; }
            .info-item .value { text-align: left; max-width: 100%; }
            .btn-group { flex-direction: column; align-items: stretch; }
            .btn-group .btn { justify-content: center; padding: 14px 20px; }
            .foto-participante { width: 100px; height: 130px; }
            .form-visitante .row { flex-direction: column; gap: 0; }
            .visitante-card { flex-direction: column; gap: 10px; text-align: center; }
            .visitante-card .info { align-items: center; }
        }
        @media (max-width: 480px) {
            .card-success { padding: 25px 18px; }
            h1 { font-size: 22px; }
            .subtitle { font-size: 14px; }
            .icon-container { width: 80px; height: 80px; }
            .icon-container .icon { font-size: 38px; }
            .container { padding: 12px; }
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="nav" id="navbar">
    <div class="wrap">
        <div class="brand">
            <a href="index.html" class="logo" style="text-decoration:none;">
                <span>CC</span>
            </a>
        </div>
        <ul id="navMenu">
            <li><a href="index.html">🏠 Início</a></li>
            <li><a href="#programacao">📅 Programação</a></li>
            <li><a href="#palestrantes">🎤 Palestrantes</a></li>
            <li><a href="index.html" class="btn-nav">📋 Inscreva-se</a></li>
        </ul>
        <button class="menu-toggle" id="menuToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- ===== CONFETTI ===== -->
<div class="confetti-container" id="confettiContainer"></div>

<!-- ===== CONTEÚDO ===== -->
<div class="container">
    <div class="card-success">
        <div class="icon-container">
            <div class="icon">🎉</div>
        </div>
        
        <h1>✅ Inscrição Confirmada!</h1>
        <p class="subtitle">Seu pagamento foi aprovado e sua vaga está garantida.</p>
        
        <?php if (!empty($foto_base64)): ?>
        <div class="foto-participante">
            <img src="<?php echo $foto_base64; ?>" alt="Foto do participante">
        </div>
        <?php endif; ?>
        
        <div class="info-box">
            <div class="info-item">
                <span class="label">👤 Nome</span>
                <span class="value"><?php echo htmlspecialchars($participante['nome_completo'] ?? ''); ?></span>
            </div>
            <div class="info-item">
                <span class="label">📧 E-mail</span>
                <span class="value"><?php echo htmlspecialchars($participante['email'] ?? ''); ?></span>
            </div>
            <div class="info-item">
                <span class="label">📱 Telefone</span>
                <span class="value"><?php echo htmlspecialchars($participante['telefone'] ?? ''); ?></span>
            </div>
            <?php if ($participante['desconto_aplicado'] == 1 && $participante['tem_visitante'] == 1): ?>
            <div class="info-item">
                <span class="label">💰 Valor do Participante</span>
                <span class="value desconto">R$ <?php echo number_format($participante['valor'], 2, ',', '.'); ?> (com desconto)</span>
            </div>
            <?php else: ?>
            <div class="info-item">
                <span class="label">💰 Valor pago</span>
                <span class="value">R$ <?php echo number_format($participante['valor'], 2, ',', '.'); ?></span>
            </div>
            <?php endif; ?>
            <div class="info-item">
                <span class="label">🏷️ Status</span>
                <span class="value status">
                    <span class="badge-success">✅ Aprovado</span>
                </span>
            </div>
            <?php if (!empty($participante['igreja'])): ?>
            <div class="info-item">
                <span class="label">⛪ Igreja</span>
                <span class="value"><?php echo htmlspecialchars($participante['igreja']); ?></span>
            </div>
            <?php endif; ?>
            
            <!-- Mostra o total pago se tiver visitante -->
            <?php if ($participante['tem_visitante'] == 1): ?>
            <div class="total-pago">
                💰 <strong>Total pago: R$ <?php echo number_format($valor_total_pago, 2, ',', '.'); ?></strong><br>
                <span style="font-size:13px;font-weight:400;">
                    <?php echo htmlspecialchars($participante['nome_completo']); ?>: R$ <?php echo number_format(VALOR_COM_VISITANTE, 2, ',', '.'); ?> + 
                    Acompanhante: R$ <?php echo number_format(VALOR_VISITANTE, 2, ',', '.'); ?>
                    <span style="color:var(--success);"> (Economia de R$ 40,00)</span>
                </span>
            </div>
            <?php endif; ?>
        </div>

        <!-- ===== VISITANTES ===== -->
        <div class="visitantes-section">
            <h3>👥 Acompanhantes</h3>
            
            <?php if (empty($visitantes)): ?>
                <p style="color: var(--muted); font-size: 14px; text-align: center; padding: 10px;">
                    Nenhum acompanhante cadastrado.
                </p>
            <?php else: ?>
                <?php foreach ($visitantes as $visitante): ?>
                    <div class="visitante-card">
                        <div class="info">
                            <span class="nome"><?php echo htmlspecialchars($visitante['nome_completo']); ?></span>
                            <span class="detalhes">
                                📧 <?php echo htmlspecialchars($visitante['email']); ?> · 
                                📱 <?php echo htmlspecialchars($visitante['telefone']); ?>
                                <?php if (!empty($visitante['igreja'])): ?>
                                    · ⛪ <?php echo htmlspecialchars($visitante['igreja']); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        <span class="status-badge <?php echo $visitante['status_pagamento']; ?>">
                            <?php if ($visitante['status_pagamento'] === 'approved'): ?>
                                ✅ Aprovado
                            <?php elseif ($visitante['status_pagamento'] === 'pending'): ?>
                                ⏳ Pendente
                            <?php else: ?>
                                ❌ Recusado
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- ===== BOTÃO ADICIONAR VISITANTE ===== -->
        <?php if ($pode_adicionar_visitante): ?>
            <button class="btn-add-visitante" id="btnAddVisitante">
                ➕ Adicionar Acompanhante (R$ 100,00)
            </button>
            <p style="font-size: 12px; color: var(--muted); margin-top: 8px;">
                💡 Ao adicionar um acompanhante, você pagará R$ 200,00 no total 
                (R$ 100,00 para você + R$ 100,00 para o acompanhante)
            </p>
        <?php else: ?>
            <?php if ($participante['tem_visitante'] == 1): ?>
                <div class="alert alert-info">
                    ✅ Você já adicionou um acompanhante. Limite de 1 por pessoa.
                </div>
            <?php elseif ($participante['desconto_aplicado'] == 1): ?>
                <div class="alert alert-info">
                    💰 Você já utilizou o desconto de acompanhante.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- ===== FORMULÁRIO VISITANTE (OCULTO) ===== -->
        <div class="form-visitante" id="formVisitante">
            <h4 style="color: var(--azul-profundo); margin-bottom: 15px;">📝 Dados do Acompanhante</h4>
            
            <div class="desconto-info">
                💰 Ao adicionar um acompanhante, você pagará R$ 200,00 no total 
                (R$ 100,00 para você + R$ 100,00 para o acompanhante). 
                <strong>Economia de R$ 40,00!</strong>
            </div>

            <div id="visitanteAlert" style="display:none;"></div>

            <div class="form-group">
                <label class="required">Nome Completo</label>
                <input type="text" id="visitante_nome" placeholder="Digite o nome completo do acompanhante">
            </div>

            <div class="row">
                <div class="col form-group">
                    <label class="required">Idade</label>
                    <input type="number" id="visitante_idade" placeholder="12" min="12" value="12">
                    <div style="font-size:12px;color:var(--muted);margin-top:4px;">Mínimo: 12 anos</div>
                </div>
                <div class="col form-group">
                    <label class="required">Sexo</label>
                    <select id="visitante_sexo">
                        <option value="">Selecione</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Feminino">Feminino</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="required">E-mail</label>
                <input type="email" id="visitante_email" placeholder="email@exemplo.com">
            </div>

            <div class="form-group">
                <label class="required">Telefone / WhatsApp</label>
                <input type="tel" id="visitante_telefone" placeholder="(27) 99999-9999">
                <div style="font-size:12px;color:var(--muted);margin-top:4px;">Com DDD, para contato</div>
            </div>

            <div class="form-group">
                <label>Foto para Identificação (3x4)</label>
                <div class="upload-area" id="uploadVisitante">
                    <div class="icon">📷</div>
                    <div class="text">
                        <strong>Clique ou arraste a foto aqui</strong><br>
                        <span style="font-size:12px;color:#999;">Formatos: JPG, PNG · Máx. 2MB</span>
                    </div>
                    <img id="preview-visitante" src="#" alt="Pré-visualização">
                </div>
                <input type="file" id="visitante_foto" accept=".jpg,.jpeg,.png" style="display:none;">
            </div>

            <div class="form-group">
                <label>Igreja (opcional)</label>
                <input type="text" id="visitante_igreja" placeholder="Nome da igreja">
            </div>

            <div class="form-group">
                <label>Responsável (para menores de idade)</label>
                <input type="text" id="visitante_responsavel" placeholder="Nome do responsável">
            </div>

            <div class="form-group">
                <label>Telefone do Responsável</label>
                <input type="tel" id="visitante_telefone_responsavel" placeholder="(27) 99999-9999">
            </div>

            <button class="btn-salvar-visitante" id="btnSalvarVisitante">
                💾 Cadastrar Acompanhante - R$ 100,00
            </button>
            <button class="btn-cancelar-visitante" id="btnCancelarVisitante">
                ❌ Cancelar
            </button>
        </div>

        <div class="mensagem">
            <strong>📩 Em breve você receberá mais informações</strong><br>
            Fique atento ao seu e-mail e WhatsApp para os detalhes do evento.
        </div>
        
        <div class="btn-group">
            <a href="index.html" class="btn btn-primary">
                🏠 Voltar para Início
            </a>
            <a href="<?php echo $whatsapp_link; ?>" target="_blank" class="btn btn-whatsapp">
                💬 Falar no WhatsApp
            </a>
        </div>
    </div>
</div>

<script>
    // ===== MENU MOBILE =====
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    menuToggle.addEventListener('click', function() {
        this.classList.toggle('active');
        navMenu.classList.toggle('open');
    });

    document.querySelectorAll('#navMenu a').forEach(link => {
        link.addEventListener('click', () => {
            menuToggle.classList.remove('active');
            navMenu.classList.remove('open');
        });
    });

    // ===== SCROLL NAVBAR =====
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    // ===== CONFETTI =====
    (function criarConfetti() {
        const container = document.getElementById('confettiContainer');
        const cores = ['#f5b81b', '#014264', '#1e6b9e', '#f9e57c', '#28a745', '#dc3545', '#6f42c1', '#ff6b6b', '#ffd93d'];
        const shapes = ['■', '●', '▲', '★', '♦', '♥'];
        
        for (let i = 0; i < 80; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.textContent = shapes[Math.floor(Math.random() * shapes.length)];
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.color = cores[Math.floor(Math.random() * cores.length)];
            confetti.style.fontSize = (Math.random() * 18 + 8) + 'px';
            confetti.style.animationDuration = (Math.random() * 10 + 6) + 's';
            confetti.style.animationDelay = (Math.random() * 12) + 's';
            container.appendChild(confetti);
        }
    })();

    // ===== UPLOAD VISITANTE =====
    const uploadVisitante = document.getElementById('uploadVisitante');
    const visitanteFoto = document.getElementById('visitante_foto');
    const previewVisitante = document.getElementById('preview-visitante');

    uploadVisitante.addEventListener('click', () => visitanteFoto.click());

    uploadVisitante.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadVisitante.classList.add('dragover');
    });

    uploadVisitante.addEventListener('dragleave', () => {
        uploadVisitante.classList.remove('dragover');
    });

    uploadVisitante.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadVisitante.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            visitanteFoto.files = e.dataTransfer.files;
            previewVisitanteFile(e.dataTransfer.files[0]);
        }
    });

    visitanteFoto.addEventListener('change', () => {
        if (visitanteFoto.files.length) {
            previewVisitanteFile(visitanteFoto.files[0]);
        }
    });

    function previewVisitanteFile(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewVisitante.src = e.target.result;
            previewVisitante.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    // ===== MOSTRAR/OCULTAR FORMULÁRIO =====
    $('#btnAddVisitante').on('click', function() {
        $('#formVisitante').toggleClass('visible');
        if ($('#formVisitante').hasClass('visible')) {
            $(this).text('➖ Cancelar Acompanhante');
        } else {
            $(this).text('➕ Adicionar Acompanhante (R$ 100,00)');
        }
    });

    $('#btnCancelarVisitante').on('click', function() {
        $('#formVisitante').removeClass('visible');
        $('#btnAddVisitante').text('➕ Adicionar Acompanhante (R$ 100,00)');
        $('#visitanteAlert').hide();
    });

    // ===== SALVAR VISITANTE =====
    $('#btnSalvarVisitante').on('click', function(e) {
        e.preventDefault();

        const btn = $(this);
        const alertDiv = $('#visitanteAlert');

        // Validações
        const nome = $('#visitante_nome').val().trim();
        const idade = parseInt($('#visitante_idade').val());
        const sexo = $('#visitante_sexo').val();
        const email = $('#visitante_email').val().trim();
        const telefone = $('#visitante_telefone').val().trim();

        if (!nome) {
            showAlert(alertDiv, 'error', 'Preencha o nome do acompanhante.');
            return;
        }

        if (!idade || idade < 12) {
            showAlert(alertDiv, 'error', 'Idade mínima: 12 anos.');
            return;
        }

        if (!sexo) {
            showAlert(alertDiv, 'error', 'Selecione o sexo.');
            return;
        }

        if (!email || !email.includes('@')) {
            showAlert(alertDiv, 'error', 'Preencha um e-mail válido.');
            return;
        }

        if (!telefone || telefone.length < 10) {
            showAlert(alertDiv, 'error', 'Preencha um telefone válido com DDD.');
            return;
        }

        const formData = new FormData();
        formData.append('participante_id', <?php echo $participante['id']; ?>);
        formData.append('nome_completo', nome);
        formData.append('idade', idade);
        formData.append('sexo', sexo);
        formData.append('email', email);
        formData.append('telefone', telefone);
        formData.append('igreja', $('#visitante_igreja').val().trim());
        formData.append('responsavel', $('#visitante_responsavel').val().trim());
        formData.append('telefone_responsavel', $('#visitante_telefone_responsavel').val().trim());

        const fotoFile = visitanteFoto.files[0];
        if (fotoFile) {
            formData.append('foto', fotoFile);
        }

        btn.prop('disabled', true).text('⏳ Processando...');

        $.ajax({
            url: 'adicionar_visitante.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                btn.prop('disabled', false).text('💾 Cadastrar Acompanhante - R$ 100,00');

                if (data.error) {
                    showAlert(alertDiv, 'error', data.error);
                    return;
                }

                if (data.success) {
                    showAlert(alertDiv, 'success', data.message);
                    
                    // Mostra o QR Code do novo pagamento
                    if (data.qr_code_base64) {
                        // Abre modal com o QR Code
                        mostrarPagamentoVisitante(data);
                    } else {
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    }
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('💾 Cadastrar Acompanhante - R$ 100,00');
                let msg = 'Erro ao cadastrar acompanhante.';
                try {
                    const resp = JSON.parse(xhr.responseText);
                    if (resp.error) msg = resp.error;
                } catch(e) {}
                showAlert(alertDiv, 'error', msg);
            }
        });
    });

    function mostrarPagamentoVisitante(data) {
        // Reutiliza o modal de pagamento
        $('#qr_code_img').attr('src', 'data:image/png;base64,' + data.qr_code_base64);
        $('#qr_code_cp').text(data.qr_code);
        $('#paymentStatus')
            .removeClass('approved')
            .addClass('pending')
            .text('⏳ Aguardando pagamento do acompanhante...');
        $('#paymentModal').addClass('active');
        $('#loadingSpinner').show();

        if (checkInterval) clearInterval(checkInterval);
        checkInterval = setInterval(() => {
            verificarPagamento(data.external_reference);
        }, 10000);

        verificarPagamento(data.external_reference);
    }

    function showAlert(div, type, message) {
        div.removeClass('alert-success alert-error alert-info').addClass('alert alert-' + type);
        div.text(message);
        div.show();
        clearTimeout(div.data('timer'));
        div.data('timer', setTimeout(() => {
            div.fadeOut();
        }, 5000));
    }

    // ===== REDIRECIONAMENTO AUTOMÁTICO (OPCIONAL) =====
    // setTimeout(() => {
    //     window.location.href = 'index.html';
    // }, 30000);

    // ===== FUNÇÕES DE PAGAMENTO (reutilizadas do index) =====
    let checkInterval = null;

    function verificarPagamento(ref) {
        $.post('verify.php', { ref: ref }, function(response) {
            const data = JSON.parse(response);

            if (data.status === 'approved') {
                clearInterval(checkInterval);
                $('#paymentStatus')
                    .removeClass('pending')
                    .addClass('approved')
                    .text('✅ Pagamento aprovado! Redirecionando...');
                $('#loadingSpinner').hide();

                setTimeout(() => {
                    window.location.href = 'sucesso.php?ref=' + ref;
                }, 2000);
            } else if (data.status === 'rejected') {
                clearInterval(checkInterval);
                $('#paymentStatus')
                    .removeClass('pending')
                    .text('❌ Pagamento recusado. Tente novamente.');
                $('#loadingSpinner').hide();
            } else {
                $('#paymentStatus').text('⏳ Aguardando pagamento do acompanhante...');
            }
        }).fail(function() {});
    }

    function fecharModal() {
        if (checkInterval) clearInterval(checkInterval);
        $('#paymentModal').removeClass('active');
    }

    // ===== COPIAR CÓDIGO PIX =====
    $(document).on('click', '#qr_code_cp', function() {
        const text = $(this).text();
        navigator.clipboard.writeText(text).then(() => {
            $(this).text('✅ Copiado!');
            setTimeout(() => {
                $(this).text(text);
            }, 2000);
        });
    });
</script>

</body>
</html>