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
    
    // Valida e sanitiza dados do participante
    $nome_completo = trim($_POST['nome_completo'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);
    $sexo = $_POST['sexo'] ?? '';
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = strtoupper(trim($_POST['estado'] ?? ''));
    $igreja = trim($_POST['igreja'] ?? '');
    $responsavel = trim($_POST['responsavel'] ?? '');
    $telefone_responsavel = trim($_POST['telefone_responsavel'] ?? '');
    
    // Validações básicas do participante
    if (empty($nome_completo) || empty($email) || empty($telefone)) {
        die(json_encode(['error' => 'Preencha todos os campos obrigatórios']));
    }
    
    if ($idade < 12) {
        die(json_encode(['error' => 'Idade mínima: 12 anos']));
    }
    
    // Verifica se tem visitante
    $tem_visitante = isset($_POST['tem_visitante']) && $_POST['tem_visitante'] == '1';
    
    // Processar upload da foto do participante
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
    
    // Dados do visitante (se houver)
    $visitante_dados = null;
    if ($tem_visitante) {
        $v_nome = trim($_POST['visitante_nome'] ?? '');
        $v_idade = intval($_POST['visitante_idade'] ?? 0);
        $v_sexo = $_POST['visitante_sexo'] ?? '';
        $v_email = filter_var($_POST['visitante_email'] ?? '', FILTER_VALIDATE_EMAIL);
        $v_telefone = trim($_POST['visitante_telefone'] ?? '');
        $v_igreja = trim($_POST['visitante_igreja'] ?? '');
        $v_responsavel = trim($_POST['visitante_responsavel'] ?? '');
        $v_telefone_responsavel = trim($_POST['visitante_telefone_responsavel'] ?? '');
        
        if (empty($v_nome) || empty($v_email) || empty($v_telefone)) {
            die(json_encode(['error' => 'Preencha todos os campos obrigatórios do acompanhante']));
        }
        
        if ($v_idade < 12) {
            die(json_encode(['error' => 'Idade mínima do acompanhante: 12 anos']));
        }
        
        // Processar upload da foto do visitante
        $v_foto_data = null;
        if (isset($_FILES['visitante_foto']) && $_FILES['visitante_foto']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['visitante_foto']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png'];
            if (!in_array($ext, $allowed)) {
                die(json_encode(['error' => 'Formato de foto do acompanhante não permitido. Use JPG ou PNG.']));
            }
            
            if ($_FILES['visitante_foto']['size'] > 2 * 1024 * 1024) {
                die(json_encode(['error' => 'Foto do acompanhante muito grande. Máximo: 2MB']));
            }
            
            $v_foto_data = file_get_contents($_FILES['visitante_foto']['tmp_name']);
        }
        
        $visitante_dados = [
            'nome' => $v_nome,
            'idade' => $v_idade,
            'sexo' => $v_sexo,
            'email' => $v_email,
            'telefone' => $v_telefone,
            'foto' => $v_foto_data,
            'igreja' => $v_igreja,
            'responsavel' => $v_responsavel,
            'telefone_responsavel' => $v_telefone_responsavel
        ];
    }
    
    // Gera referência externa para o participante
    $externalReference = geraString(24);
    
    // Define os valores
    if ($tem_visitante) {
        $valor_total = VALOR_COM_VISITANTE + VALOR_VISITANTE; // R$ 200,00
        $valor_participante = VALOR_COM_VISITANTE; // R$ 100,00
        $valor_original = VALOR_SEM_VISITANTE; // R$ 120,00
    } else {
        $valor_total = VALOR_SEM_VISITANTE; // R$ 120,00
        $valor_participante = VALOR_SEM_VISITANTE; // R$ 120,00
        $valor_original = null;
    }
    
    // Monta dados do pagador
    $pagador = [
        "first_name" => explode(' ', $nome_completo)[0] ?? $nome_completo,
        "last_name" => implode(' ', array_slice(explode(' ', $nome_completo), 1)) ?? '',
        "email" => $email
    ];
    
    // Descrição do pagamento
    $descricao = "Inscrição Congresso - " . $nome_completo;
    if ($tem_visitante && $visitante_dados) {
        $descricao .= " + Acompanhante: " . $visitante_dados['nome'];
    }
    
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
    
    // Salva o participante
    $stmt = $pdo->prepare("
        INSERT INTO participantes (
            nome_completo, idade, sexo, email, telefone, foto,
            endereco, cidade, estado, igreja, responsavel, telefone_responsavel,
            status_pagamento, valor, external_reference, payment_id, qr_code, qr_code_base64,
            tem_visitante, desconto_aplicado, valor_original
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $nome_completo,
        $idade,
        $sexo,
        $email,
        $telefone,
        $foto_data,
        $endereco,
        $cidade,
        $estado,
        $igreja,
        $responsavel,
        $telefone_responsavel,
        $valor_participante,
        $externalReference,
        $paymentId,
        $transactionData['qr_code'] ?? '',
        $transactionData['qr_code_base64'] ?? '',
        0, // tem_visitante (será atualizado depois)
        $tem_visitante ? 1 : 0, // desconto_aplicado
        $valor_original
    ]);
    
    $participanteId = $pdo->lastInsertId();
    
    // Se tiver visitante, salva na tabela visitantes
    $visitante_id = null;
    if ($tem_visitante && $visitante_dados) {
        // Salva o visitante com a MESMA referência do participante
        $stmt = $pdo->prepare("
            INSERT INTO visitantes (
                participante_id, 
                nome_completo, 
                idade, 
                sexo, 
                email, 
                telefone, 
                foto,
                igreja, 
                responsavel, 
                telefone_responsavel,
                status_pagamento, 
                valor, 
                external_reference, 
                payment_id,
                created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $participanteId,
            $visitante_dados['nome'],
            $visitante_dados['idade'],
            $visitante_dados['sexo'],
            $visitante_dados['email'],
            $visitante_dados['telefone'],
            $visitante_dados['foto'],
            $visitante_dados['igreja'],
            $visitante_dados['responsavel'],
            $visitante_dados['telefone_responsavel'],
            VALOR_VISITANTE, // R$ 100,00
            $externalReference, // MESMA referência do participante
            $paymentId // MESMO payment_id do participante
        ]);
        
        $visitante_id = $pdo->lastInsertId();
        
        // Atualiza o participante marcando que tem visitante
        $stmt = $pdo->prepare("
            UPDATE participantes 
            SET tem_visitante = 1, 
                valor = ?,
                desconto_aplicado = 1,
                valor_original = ?
            WHERE id = ?
        ");
        $stmt->execute([
            VALOR_COM_VISITANTE, // R$ 100,00
            VALOR_SEM_VISITANTE, // R$ 120,00
            $participanteId
        ]);
        
        // Log do visitante
        $stmt = $pdo->prepare("
            INSERT INTO logs_visitante (participante_id, visitante_id, action, external_reference)
            VALUES (?, ?, 'created', ?)
        ");
        $stmt->execute([$participanteId, $visitante_id, $externalReference]);
    }
    
    $pdo->commit();
    
    // Cria arquivo de transação
    if (!is_dir("transactions")) {
        mkdir("transactions", 0755, true);
    }
    file_put_contents("transactions/$externalReference", "pending;$paymentId");
    
    // Retorna dados do pagamento
    $arr = [
        'qr_code' => $transactionData['qr_code'] ?? '',
        'qr_code_base64' => $transactionData['qr_code_base64'] ?? '',
        'payment_url' => $transactionData['ticket_url'] ?? '',
        'id' => $data['id'],
        'ref' => $externalReference,
        'participante_id' => $participanteId,
        'tem_visitante' => $tem_visitante,
        'visitante_id' => $visitante_id,
        'valor_total' => $valor_total,
        'descricao' => $descricao
    ];
    
    echo json_encode($arr);
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}