<?php
/**
 * ARCHIVO DE EJEMPLO - CONFIGURACIÓN DE LA API DE GEMINI
 * 
 * INSTRUCCIONES:
 * 1. Copia este archivo y renómbralo a: gemini_config.php
 * 2. Obtén tu API Key de: https://makersuite.google.com/app/apikey
 * 3. Reemplaza 'TU_API_KEY_AQUI' con tu API Key real
 * 4. Guarda el archivo
 * 
 * IMPORTANTE: 
 * - El archivo gemini_config.php está en .gitignore para proteger tu API Key
 * - NUNCA compartas tu API Key públicamente
 */

// ⚠️ REEMPLAZA ESTO CON TU API KEY DE GEMINI
define('GEMINI_API_KEY', 'TU_API_KEY_AQUI');

// URL de la API (no modificar)
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent');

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
