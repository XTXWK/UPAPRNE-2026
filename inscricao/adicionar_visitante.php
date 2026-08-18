<?php
include("config.php");

// Valida se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['error' => 'Método não permitido']));
}

try {
    $pdo = getDBConnection();
    $pdo->beginTransaction();
    
    // Recebe dados do visitante
    $participante_id = intval($_POST['participante_id'] ?? 0);
    $nome_completo = trim($_POST['nome_completo'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);
    $sexo = $_POST['sexo'] ?? '';
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telefone = trim($_POST['telefone'] ?? '');
    $igreja = trim($_POST['igreja'] ?? '');
    $responsavel = trim($_POST['responsavel'] ?? '');
    $telefone_responsavel = trim($_POST['telefone_responsavel'] ?? '');
    
    // Validações
    if (!$participante_id) {
        die(json_encode(['error' => 'Participante não identificado']));
    }
    
    if (empty($nome_completo) || empty($email) || empty($telefone)) {
        die(json_encode(['error' => 'Preencha todos os campos obrigatórios']));
    }
    
    if ($idade < 12) {
        die(json_encode(['error' => 'Idade mínima: 12 anos']));
    }
    
    // Verifica se o participante existe e se já tem visitante
    $stmt = $pdo->prepare("SELECT id, tem_visitante, desconto_aplicado, external_reference, email, nome_completo FROM participantes WHERE id = ?");
    $stmt->execute([$participante_id]);
    $participante = $stmt->fetch();
    
    if (!$participante) {
        die(json_encode(['error' => 'Participante não encontrado']));
    }
    
    if ($participante['tem_visitante'] == 1) {
        die(json_encode(['error' => 'Este participante já possui um acompanhante cadastrado']));
    }
    
    // Processar upload da foto
    $foto_data = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowed)) {
            die(json_encode(['error' => 'Formato de foto não permitido. Use JPG ou PNG.']));
        }
        
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            die(json_encode(['error' => 'Foto muito grande. Máximo: 2MB']));
        }
        
        $foto_data = file_get_contents($_FILES['foto']['tmp_name']);
    }
    
    // USAR A MESMA REFERÊNCIA DO PARTICIPANTE
    $externalReference = $participante['external_reference'];
    
    // Valor total: R$ 200,00 (R$ 100,00 participante + R$ 100,00 visitante)
    $valor_total = VALOR_COM_VISITANTE + VALOR_VISITANTE; // R$ 200,00
    
    // Monta dados do pagador
    $pagador = [
        "first_name" => explode(' ', $participante['nome_completo'])[0] ?? $participante['nome_completo'],
        "last_name" => implode(' ', array_slice(explode(' ', $participante['nome_completo']), 1)) ?? '',
        "email" => $participante['email']
    ];
    
    // Descrição do pagamento
    $descricao = "Inscrição Congresso - " . $participante['nome_completo'] . " + Acompanhante: " . $nome_completo;
    
    // Informações do pagamento - valor total
    $infos = [
        "notification_url" => NOTIFICATION_URL,
        "description" => $descricao,
        "external_reference" => $externalReference,
        "transaction_amount" => $valor_total,
        "payment_method_id" => "pix"
    ];
    
    $payment = array_merge(["payer" => $pagador], $infos);
    $payment = json_encode($payment);
    
    $uuid = generateUUID();
    
    // Envia para API do Mercado Pago
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.mercadopago.com/v1/payments/",
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payment,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . ACESS_TOKEN,
            'X-Idempotency-Key: ' . $uuid,
            'Content-Type: application/json'
        ]
    ]);
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    $data = json_decode($response, true);
    
    if (!isset($data['id']) || !isset($data['point_of_interaction']['transaction_data'])) {
        throw new Exception('Erro ao criar pagamento: ' . ($data['message'] ?? 'Resposta inválida'));
    }
    
    $transactionData = $data['point_of_interaction']['transaction_data'];
    $paymentId = $data['id'];
    
    // Atualiza o participante com desconto
    $stmt = $pdo->prepare("
        UPDATE participantes 
        SET tem_visitante = 1, 
            desconto_aplicado = 1,
            valor_original = ?,
            valor = ?,
            payment_id = ?,
            qr_code = ?,
            qr_code_base64 = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([
        VALOR_SEM_VISITANTE, // R$ 120,00
        VALOR_COM_VISITANTE, // R$ 100,00
        $paymentId,
        $transactionData['qr_code'] ?? '',
        $transactionData['qr_code_base64'] ?? '',
        $participante_id
    ]);
    
    // Salva o visitante com a MESMA referência
    $stmt = $pdo->prepare("
        INSERT INTO visitantes (
            participante_id, nome_completo, idade, sexo, email, telefone, foto,
            igreja, responsavel, telefone_responsavel,
            status_pagamento, valor, external_reference, payment_id,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, NOW())
    ");
    
    $stmt->execute([
        $participante_id,
        $nome_completo,
        $idade,
        $sexo,
        $email,
        $telefone,
        $foto_data,
        $igreja,
        $responsavel,
        $telefone_responsavel,
        VALOR_VISITANTE, // R$ 100,00
        $externalReference,
        $paymentId
    ]);
    
    $visitanteId = $pdo->lastInsertId();
    
    // Log da operação
    $stmt = $pdo->prepare("
        INSERT INTO logs_visitante (participante_id, visitante_id, action, external_reference)
        VALUES (?, ?, 'created', ?)
    ");
    $stmt->execute([$participante_id, $visitanteId, $externalReference]);
    
    $pdo->commit();
    
    // Atualiza arquivo de transação
    if (!is_dir("transactions")) {
        mkdir("transactions", 0755, true);
    }
    file_put_contents("transactions/$externalReference", "pending;$paymentId");
    
    echo json_encode([
        'success' => true,
        'message' => 'Acompanhante cadastrado com sucesso! Pagamento total: R$ 200,00',
        'qr_code' => $transactionData['qr_code'] ?? '',
        'qr_code_base64' => $transactionData['qr_code_base64'] ?? '',
        'external_reference' => $externalReference,
        'payment_id' => $paymentId,
        'visitante_id' => $visitanteId,
        'valor_total' => $valor_total
    ]);
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}