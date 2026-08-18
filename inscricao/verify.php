<?php
include("config.php");

$reference = $_POST['ref'] ?? null;

if (!$reference) {
    http_response_code(400);
    die(json_encode(['error' => 'Referência não fornecida']));
}

try {
    $pdo = getDBConnection();
    
    // Busca no banco de dados - primeiro em participantes
    $stmt = $pdo->prepare("SELECT * FROM participantes WHERE external_reference = ?");
    $stmt->execute([$reference]);
    $participante = $stmt->fetch();
    
    if (!$participante) {
        die(json_encode(['status' => 'not_found']));
    }
    
    $paymentId = $participante['payment_id'];
    
    // Verifica na API do Mercado Pago
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.mercadopago.com/v1/payments/' . $paymentId,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => [
            'accept: application/json',
            'content-type: application/json',
            'Authorization: Bearer ' . ACESS_TOKEN
        ]
    ]);
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    $data = json_decode($response, true);
    $status = $data['status'] ?? 'unknown';
    
    if ($status === 'approved') {
        // Atualiza o participante
        if ($participante['status_pagamento'] !== 'approved') {
            $pdo->beginTransaction();
            
            // Atualiza participante
            $stmt = $pdo->prepare("
                UPDATE participantes 
                SET status_pagamento = 'approved', updated_at = NOW()
                WHERE external_reference = ?
            ");
            $stmt->execute([$reference]);
            
            // Se tiver visitante, atualiza também
            if ($participante['tem_visitante'] == 1) {
                $stmt = $pdo->prepare("
                    UPDATE visitantes 
                    SET status_pagamento = 'approved', updated_at = NOW()
                    WHERE external_reference = ?
                ");
                $stmt->execute([$reference]);
            }
            
            // Log do pagamento
            $stmt = $pdo->prepare("
                INSERT INTO logs_pagamento (participante_id, external_reference, status, response_data)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $participante['id'] ?? null,
                $reference,
                $status,
                $response
            ]);
            
            $pdo->commit();
            
            // Atualiza arquivo (compatibilidade)
            if (!is_dir("transactions")) {
                mkdir("transactions", 0755, true);
            }
            file_put_contents("transactions/$reference", "approved;$paymentId");
        }
    }
    
    echo json_encode(['status' => $status, 'payment_id' => $paymentId]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}