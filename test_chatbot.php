<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Chatbot - InventoryOS</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .test-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .test-section h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #1f2937;
        }
        .status-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 6px;
        }
        .status-icon {
            font-size: 20px;
        }
        .status-text {
            flex: 1;
            font-size: 14px;
            color: #4b5563;
        }
        .btn-test {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-test:hover {
            transform: scale(1.05);
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }
        .alert-info {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            color: #1e40af;
        }
        code {
            background: #1f2937;
            color: #10b981;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>🤖 Test del Chatbot - InventoryOS</h1>
        
        <div class="alert alert-warning">
            <strong>⚠️ Importante:</strong> Antes de probar el chatbot, asegúrate de haber configurado tu API Key de Gemini en <code>gemini_config.php</code>
        </div>

        <div class="test-section">
            <h2>📋 Checklist de Instalación</h2>
            
            <div class="status-item">
                <span class="status-icon">📄</span>
                <span class="status-text">
                    <strong>chat_context.php</strong> - Generador de contexto
                    <?php echo file_exists('chat_context.php') ? '✅' : '❌ NO ENCONTRADO'; ?>
                </span>
            </div>
            
            <div class="status-item">
                <span class="status-icon">🔧</span>
                <span class="status-text">
                    <strong>chat.php</strong> - Backend del chatbot
                    <?php echo file_exists('chat.php') ? '✅' : '❌ NO ENCONTRADO'; ?>
                </span>
            </div>
            
            <div class="status-item">
                <span class="status-icon">🎨</span>
                <span class="status-text">
                    <strong>chat_widget.php</strong> - Widget flotante
                    <?php echo file_exists('chat_widget.php') ? '✅' : '❌ NO ENCONTRADO'; ?>
                </span>
            </div>
            
            <div class="status-item">
                <span class="status-icon">🔑</span>
                <span class="status-text">
                    <strong>gemini_config.php</strong> - Configuración
                    <?php echo file_exists('gemini_config.php') ? '✅' : '❌ NO ENCONTRADO - Copia gemini_config.example.php'; ?>
                </span>
            </div>
            
            <div class="status-item">
                <span class="status-icon">🖼️</span>
                <span class="status-text">
                    <strong>Icono_chat_bot.png</strong> - Icono del bot
                    <?php echo file_exists('Icono_chat_bot.png') ? '✅' : '❌ NO ENCONTRADO'; ?>
                </span>
            </div>
        </div>

        <?php if (file_exists('gemini_config.php')): ?>
            <?php 
                require_once 'gemini_config.php';
                $validacion = validarGeminiConfig();
            ?>
            
            <div class="test-section">
                <h2>🔑 Estado de la API Key</h2>
                
                <?php if ($validacion['valido']): ?>
                    <div class="alert alert-info">
                        <strong>✅ API Key configurada correctamente</strong><br>
                        El chatbot está listo para usarse.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <strong>⚠️ API Key no configurada</strong><br>
                        <?php echo $validacion['mensaje']; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (file_exists('chat_context.php') && file_exists('connect.php')): ?>
            <div class="test-section">
                <h2>📊 Test del Contexto</h2>
                
                <button class="btn-test" onclick="testContext()">
                    Probar Generación de Contexto
                </button>
                
                <div id="contextResult" style="margin-top: 15px;"></div>
            </div>
        <?php endif; ?>

        <div class="test-section">
            <h2>📖 Instrucciones</h2>
            
            <ol style="line-height: 1.8;">
                <li>Si <code>gemini_config.php</code> no existe, cópialo de <code>gemini_config.example.php</code></li>
                <li>Obtén tu API Key en: <a href="https://makersuite.google.com/app/apikey" target="_blank">Google AI Studio</a></li>
                <li>Edita <code>gemini_config.php</code> y pega tu API Key</li>
                <li>Recarga esta página para verificar</li>
                <li>Ve a <a href="principal.php">principal.php</a> para ver el chatbot en acción</li>
            </ol>
        </div>

        <div class="test-section">
            <h2>🎯 Preguntas de Prueba</h2>
            
            <p>Una vez configurado, prueba estas preguntas:</p>
            <ul>
                <li>"¿Cuántos productos tengo en inventario?"</li>
                <li>"¿Hay alertas de stock?"</li>
                <li>"Dame un resumen de las ventas"</li>
                <li>"¿Cuáles son los productos más vendidos?"</li>
                <li>"¿Cuánto dinero hemos invertido en compras?"</li>
            </ul>
        </div>
    </div>

    <script>
        async function testContext() {
            const resultDiv = document.getElementById('contextResult');
            resultDiv.innerHTML = '<p style="color: #667eea;">⏳ Generando contexto...</p>';
            
            try {
                const response = await fetch('chat_context.php');
                const data = await response.json();
                
                if (data.success) {
                    resultDiv.innerHTML = `
                        <div style="background: white; padding: 15px; border-radius: 6px; margin-top: 10px;">
                            <strong style="color: #10b981;">✅ Contexto generado exitosamente</strong>
                            <pre style="margin-top: 10px; padding: 10px; background: #f3f4f6; border-radius: 4px; font-size: 12px; max-height: 300px; overflow-y: auto;">${data.contexto}</pre>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div style="background: #fee2e2; padding: 15px; border-radius: 6px; color: #991b1b;">
                            <strong>❌ Error:</strong> ${data.error}
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML = `
                    <div style="background: #fee2e2; padding: 15px; border-radius: 6px; color: #991b1b;">
                        <strong>❌ Error de conexión:</strong> ${error.message}
                    </div>
                `;
            }
        }
    </script>
</body>
</html>
