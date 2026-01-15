<?php
/**
 * BACKEND DEL CHATBOT - API HANDLER
 * Recibe mensajes del usuario y los procesa con Gemini AI
 */

header('Content-Type: application/json');
require_once 'security.php';
require_once 'chat_context.php';
require_once 'gemini_config.php';

/**
 * Función para llamar a la API de Gemini usando cURL
 */
function llamarGeminiAPI($mensaje_usuario, $contexto_sistema) {
    $api_key = GEMINI_API_KEY;
    $url = GEMINI_API_URL . '?key=' . $api_key;
    
    // Construir el prompt completo
    $prompt_completo = $contexto_sistema . "\n\n---\n\n";
    $prompt_completo .= "PREGUNTA DEL USUARIO:\n" . $mensaje_usuario;
    
    // Estructura del payload según la documentación de Gemini
    $payload = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt_completo]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024,
        ],
        'safetySettings' => [
            [
                'category' => 'HARM_CATEGORY_HARASSMENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_HATE_SPEECH',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ]
        ]
    ];
    
    // Inicializar cURL
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    
    // Ejecutar petición
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    
    curl_close($ch);
    
    // Manejo de errores de cURL
    if ($curl_error) {
        throw new Exception("Error de conexión: " . $curl_error);
    }
    
    if ($http_code !== 200) {
        $error_data = json_decode($response, true);
        $error_msg = isset($error_data['error']['message']) 
            ? $error_data['error']['message'] 
            : "Error HTTP $http_code";
        throw new Exception("Error de API: " . $error_msg);
    }
    
    // Decodificar respuesta
    $result = json_decode($response, true);
    
    if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        throw new Exception("Respuesta inválida de la API");
    }
    
    return $result['candidates'][0]['content']['parts'][0]['text'];
}

/**
 * Procesar la petición del usuario
 */
try {
    // Validar método POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método no permitido");
    }
    
    // Obtener el mensaje del usuario
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['mensaje']) || empty(trim($input['mensaje']))) {
        throw new Exception("El mensaje no puede estar vacío");
    }
    
    $mensaje_usuario = trim($input['mensaje']);
    
    // Validar longitud del mensaje
    if (strlen($mensaje_usuario) > 500) {
        throw new Exception("El mensaje es demasiado largo (máximo 500 caracteres)");
    }
    
    // Validar API Key
    $config_validacion = validarGeminiConfig();
    if (!$config_validacion['valido']) {
        throw new Exception($config_validacion['mensaje']);
    }
    
    // Generar contexto del sistema
    $contexto_sistema = generarContextoSistema($conn);
    
    // Llamar a la API de Gemini
    $respuesta_ia = llamarGeminiAPI($mensaje_usuario, $contexto_sistema);
    
    // Guardar en historial (opcional - puedes crear una tabla para esto)
    // $sql = "INSERT INTO chat_historial (usuario_id, mensaje, respuesta, fecha) VALUES (?, ?, ?, NOW())";
    // $stmt = $conn->prepare($sql);
    // $stmt->bind_param("iss", $_SESSION['user_id'], $mensaje_usuario, $respuesta_ia);
    // $stmt->execute();
    
    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'respuesta' => $respuesta_ia,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    // Manejo de errores
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}
?>
