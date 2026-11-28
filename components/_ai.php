<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'chat') {
    ini_set('display_errors', 0);
    header('Content-Type: application/json');

    $apiKey = '';
    if (file_exists(__DIR__ . '/.env')) {
        $env = parse_ini_file(__DIR__ . '/.env');
        $apiKey = $env['XAI_API_KEY'] ?? '';
    }

    if ($apiKey === '') {
        echo json_encode(['reply' => 'XAI_API_KEY saknas i .env']);
        exit;
    }

    if (!function_exists('curl_init')) {
        echo json_encode(['reply' => 'PHP cURL är inte aktiverat i php.ini']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $userMessage = trim($input['fullMessage'] ?? '');

    if ($userMessage === '') {
        echo json_encode(['reply' => 'Skriv en fråga först.']);
        exit;
    }

    $data = [
        'model' => 'grok-4.7',
        'messages' => [
            ['role' => 'system', 'content' => 'Du är en hjälpsam matematikassistent. Svara kortfattat på svenska. Använd vanlig text, ingen markdown.'],
            ['role' => 'user', 'content' => $userMessage]
        ]
    ];

    $ch = curl_init('https://api.x.ai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: MathKeyboardApp/1.0',
            'Authorization: Bearer ' . $apiKey
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);


    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        echo json_encode(['reply' => 'cURL-fel: ' . $curlError]);
        exit;
    }

    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content']
        ?? $result['error']['fullMessage']
        ?? $response;

    echo json_encode(['reply' => $reply]);
    exit;
}
?>



<div class="ai-panel">
    <h1>AI</h1>
    <div id="ai-chat-log"></div>
    <input type="text" id="ai-input" placeholder="Fråga om matematik">
    <button id="ai-send-btn" class="btn">Skicka</button>
</div>

<script type="module">
import { save, load } from '/1.5.7/save.js';
import { getCalcContext } from '/1.5.7/script.js';

const AI_KEY = 'kalkylator-ai-chat';

const aiInput = document.getElementById('ai-input');
const aiLog = document.getElementById('ai-chat-log');
const aiSendBtn = document.getElementById('ai-send-btn');

const storedMessages = load(AI_KEY, []);
aiLog.innerHTML = storedMessages;


async function sendAiMessage() {
    let message = aiInput.value.trim();
    if (!message) return;

    aiLog.innerHTML += `<p><strong>Du:</strong> ${message}</p>`;
    aiInput.value = '';

    let calc = getCalcContext();

    let fullMessage = message;
    fullMessage += `\n\nKalkylatorns historik:\n${calc.history.join('\n')}`;
    fullMessage += `\n\nNuvarande uttryck: ${calc.current}`;
    fullMessage += `\n\nTidigare chatt:\n${aiLog.innerHTML}`;

    const res = await fetch('/1.5.7/components/_ai.php?action=chat', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ fullMessage })
    });

    const data = await res.json();
    aiLog.innerHTML += `<p><strong>AI:</strong> ${data.reply}</p>`;
    aiLog.scrollTop = aiLog.scrollHeight;

    save(AI_KEY, aiLog.innerHTML);
}

aiSendBtn.addEventListener('click', sendAiMessage);
aiInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') sendAiMessage();
});
</script>