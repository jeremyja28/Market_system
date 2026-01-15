<?php
/**
 * CONFIGURACIÓN DE LA API DE GEMINI
 * 
 * INSTRUCCIONES PARA OBTENER TU API KEY:
 * 1. Ve a: https://makersuite.google.com/app/apikey
 * 2. Inicia sesión con tu cuenta de Google
 * 3. Click en "Create API Key"
 * 4. Copia la API Key generada
 * 5. Pégala abajo reemplazando 'TU_API_KEY_AQUI'
 * 
 * IMPORTANTE: 
 * - NO compartas esta API Key públicamente
 * - NO la subas a repositorios públicos (agregar a .gitignore)
 * - La API de Gemini tiene límites de uso gratuitos
 */

// ⚠️ REEMPLAZA ESTO CON TU API KEY DE GEMINI
define('GEMINI_API_KEY', 'AIzaSyD3_liyynDJ8nf7yUtNi3Mp-dWPJoWPx0Q');

// URL de la API (no modificar)
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent');

// Configuración adicional
define('GEMINI_MAX_TOKENS', 1024);
define('GEMINI_TEMPERATURE', 0.7);
define('GEMINI_TIMEOUT', 30);

// Validar que se haya configurado la API Key
function validarGeminiConfig() {
    if (GEMINI_API_KEY === 'TU_API_KEY_AQUI' || empty(GEMINI_API_KEY)) {
        return [
            'valido' => false,
            'mensaje' => '⚠️ Por favor configura tu API Key de Gemini en gemini_config.php'
        ];
    }
    return ['valido' => true];
}
?>
