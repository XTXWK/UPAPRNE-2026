<?php
include("config.php");

// Recebe notificação do Mercado Pago
$data = file_get_contents('php://input');
$data = json_decode($data, true);

if (!$data) {
    http_response_code(400);
    die('Dados inválidos');
}

try {
    $pdo = getDBConnection();
    
    $paymentId = $data['data']['id'] ?? null;
    $action = $data['action'] ?? null;
    
    if (!$paymentId || $action !== 'payment.created') {
        http_response_code(200);
        die('Ignorado');
    }
    
    // Busca detalhes do pagamento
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
    
    $paymentData = json_decode($response, true);
    $externalReference = $paymentData['external_reference'] ?? null;
    $status = $paymentData['status'] ?? null;
    
    if ($externalReference && $status === 'approved') {
        $pdo->beginTransaction();
        
        // Busca o participante
        $stmt = $pdo->prepare("SELECT id, tem_visitante FROM participantes WHERE external_reference = ?");
        $stmt->execute([$externalReference]);
        $participante = $stmt->fetch();
        
        if ($participante) {
            // Atualiza participante
            $stmt = $pdo->prepare("
                UPDATE participantes 
                SET status_pagamento = 'approved', updated_at = NOW()
                WHERE external_reference = ?
            ");
            $stmt->execute([$externalReference]);
            
            // Se tiver visitante, atualiza também
            if ($participante['tem_visitante'] == 1) {
                $stmt = $pdo->prepare("
                    UPDATE visitantes 
                    SET status_pagamento = 'approved', updated_at = NOW()
                    WHERE external_reference = ?
                ");
                $stmt->execute([$externalReference]);
            }
            
            // Log
            $stmt = $pdo->prepare("
                INSERT INTO logs_pagamento (participante_id, external_reference, status, response_data)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $participante['id'] ?? null,
                $externalReference,
                $status,
                $response
            ]);
        }
        
        $pdo->commit();
        
        // Atualiza arquivo (compatibilidade)
        if (!is_dir("transactions")) {
            mkdir("transactions", 0755, true);
        }
        file_put_contents("transactions/$externalReference", "approved;$paymentId");
    }
    
    http_response_code(200);
    echo 'OK';
    
} catch (Exception $e) {
    http_response_code(500);
    error_log('Erro no notification.php: ' . $e->getMessage());
}