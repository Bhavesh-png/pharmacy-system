<?php

header('Content-Type: application/json');


$apiKey = 'AIzaSyAQxeRI2XlTR8AHoMUbowlPrCI_JSq7GwM'; 

if (empty($apiKey)) {
    echo json_encode(['error' => 'API Key is missing. Please add your Google Gemini API Key in api/chatbot.php.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['error' => 'No message provided.']);
    exit;
}


$data = [
    'contents' => [
        [
            'parts' => [
                ['text' => "You are a helpful and polite virtual assistant for MediHeal Pharmacy. Keep answers concise. Answer the user's query: " . $userMessage]
            ]
        ]
    ]
];

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    $curlError = curl_error($ch);
    if (empty($curlError)) {
        echo json_encode(['error' => 'API Error (HTTP ' . $httpCode . '): ' . $response]);
    } else {
        echo json_encode(['error' => 'Failed to connect: ' . $curlError . ' (HTTP ' . $httpCode . ')']);
    }
    exit;
}

$responseData = json_decode($response, true);
$botReply = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'I could not generate a response.';

echo json_encode(['reply' => trim($botReply)]);
?>
