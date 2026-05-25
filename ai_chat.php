<?php
// ai_chat.php - LIVE SERVER COMPATIBLE VERSION
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
global $conn; 

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$user_message = isset($input['message']) ? htmlspecialchars(trim($input['message'])) : '';

if (empty($user_message)) {
    echo json_encode(['reply' => 'Please ask a question.']);
    exit;
}

$api_key = GEMINI_API_KEY; 

// Resetting model to find a high-limit model on live server
unset($_SESSION['working_gemini_model']);

if (empty($_SESSION['working_gemini_model'])) {
    $list_url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $api_key;
    $ch_list = curl_init($list_url);
    curl_setopt($ch_list, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch_list, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch_list, CURLOPT_SSL_VERIFYHOST, false); // Crucial for live servers
    $list_response = curl_exec($ch_list);
    curl_close($ch_list);
    
    $list_data = json_decode($list_response, true);
    $found_model = "";
    
    if (isset($list_data['models'])) {
        foreach ($list_data['models'] as $m) {
            if (isset($m['supportedGenerationMethods']) && in_array('generateContent', $m['supportedGenerationMethods'])) {
                if (strpos($m['name'], '2.0') !== false || strpos($m['name'], '2.5') !== false) {
                    continue; 
                }
                $found_model = $m['name']; 
                break; 
            }
        }
    }
    $_SESSION['working_gemini_model'] = !empty($found_model) ? $found_model : "models/gemini-1.5-flash"; 
}

$working_model = $_SESSION['working_gemini_model'];

$user_id = $_SESSION['user_id'] ?? 0;
$income = 0; $expense = 0;

if ($user_id > 0 && isset($conn)) {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) FROM income WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $income = $stmt->get_result()->fetch_row()[0] ?? 0;

    $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $expense = $stmt->get_result()->fetch_row()[0] ?? 0;
}

$system_prompt = "You are a professional financial assistant. The user's current monthly income is ₹{$income} and expenses are ₹{$expense}. Always base your advice on this real data. Keep your response brief, direct, and actionable (maximum 2 sentences). Ask one short follow-up question. User Question: ";

$url = "https://generativelanguage.googleapis.com/v1beta/" . $working_model . ":generateContent?key=" . $api_key;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["contents" => [["parts" => [["text" => $system_prompt . $user_message]]]]]));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // Crucial for live servers

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
    $ai_reply = $result['candidates'][0]['content']['parts'][0]['text'];
    echo json_encode(['reply' => trim(str_replace(['**', '*'], '', $ai_reply))]);
} else {
    echo json_encode(['reply' => "Data loaded successfully! Ask me anything about your dashboard."]);
}
?>