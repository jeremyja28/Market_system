<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Widget Chatbot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f3f4f6;
        }
        .info-box {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
        }
        .checklist {
            list-style: none;
            padding: 0;
        }
        .checklist li {
            padding: 10px;
            margin: 5px 0;
            background: #f9fafb;
            border-radius: 5px;
        }
        .status-ok {
            color: #10b981;
            font-weight: bold;
        }
        .status-error {
            color: #ef4444;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php
// Mostrar todos los errores de PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simular sesión para evitar errores
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['usuario'] = 'Test';
$_SESSION['user_id'] = 1;
?>
    <div class="info-box">
        <h1>🤖 Test del Widget de Chatbot</h1>
        <p>Esta página prueba si el widget del chatbot se carga correctamente.</p>
        
        <h2>Checklist:</h2>
        <ul class="checklist">
            <li>✅ Debe aparecer un botón circular morado abajo a la derecha</li>
            <li>✅ El botón debe tener el icono del chatbot</li>
            <li>✅ Al hacer clic debe abrirse una ventana de chat</li>
            <li>✅ Debe haber un mensaje de bienvenida</li>
        </ul>
        
        <h2>Instrucciones:</h2>
        <ol>
            <li>Abre la consola del navegador (F12)</li>
            <li>Busca el mensaje: "🤖 Chatbot widget cargado correctamente"</li>
            <li>Verifica que no haya errores en rojo</li>
            <li>Busca el botón flotante abajo a la derecha</li>
        </ol>
        
        <h2>Archivos necesarios:</h2>
        <ul class="checklist">
            <li>
                <span class="status-<?php echo file_exists('chat_widget.php') ? 'ok' : 'error'; ?>">
                    <?php echo file_exists('chat_widget.php') ? '✅' : '❌'; ?>
                </span>
                chat_widget.php
            </li>
            <li>
                <span class="status-<?php echo file_exists('Icono_chat_bot.png') ? 'ok' : 'error'; ?>">
                    <?php echo file_exists('Icono_chat_bot.png') ? '✅' : '❌'; ?>
                </span>
                Icono_chat_bot.png
            </li>
            <li>
                <span class="status-<?php echo file_exists('chat.php') ? 'ok' : 'error'; ?>">
                    <?php echo file_exists('chat.php') ? '✅' : '❌'; ?>
                </span>
                chat.php
            </li>
            <li>
                <span class="status-<?php echo file_exists('gemini_config.php') ? 'ok' : 'error'; ?>">
                    <?php echo file_exists('gemini_config.php') ? '✅' : '❌'; ?>
                </span>
                gemini_config.php
            </li>
        </ul>
        
        <div style="margin-top: 30px; padding: 20px; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 5px;">
            <strong>⚠️ Nota:</strong> Si el botón no aparece, revisa la consola del navegador para ver los errores.
        </div>
    </div>

    <!-- DEBUGGING: Verificar inclusión -->
    <?php
    echo '<div style="position: fixed; top: 10px; left: 10px; background: yellow; padding: 10px; border: 2px solid red; z-index: 999999;">';
    echo 'WIDGET STATUS: ';
    
    if (file_exists('chat_widget.php')) {
        echo '✅ Archivo existe<br>';
        echo 'Incluyendo widget...<br>';
        
        ob_start();
        include 'chat_widget.php';
        $widget_content = ob_get_clean();
        
        echo 'Contenido capturado: ' . strlen($widget_content) . ' bytes<br>';
        echo $widget_content;
        
        echo '<script>console.log("✅ Widget incluido - ' . strlen($widget_content) . ' bytes");</script>';
    } else {
        echo '❌ chat_widget.php NO EXISTE';
        echo '<script>console.error("❌ No se pudo incluir chat_widget.php");</script>';
    }
    echo '</div>';
    ?>
    
    <script>
        // Verificar que los elementos existan
        window.addEventListener('load', function() {
            console.log('=== DIAGNÓSTICO DEL WIDGET ===');
            
            const container = document.querySelector('.chatbot-container');
            const button = document.getElementById('chatbotToggle');
            const chatWindow = document.getElementById('chatbotWindow');
            
            console.log('- Container (.chatbot-container):', container);
            console.log('- Botón (#chatbotToggle):', button);
            console.log('- Ventana (#chatbotWindow):', chatWindow);
            
            if (container) {
                console.log('✅ Container encontrado');
                const style = window.getComputedStyle(container);
                console.log('  Position:', style.position);
                console.log('  Bottom:', style.bottom);
                console.log('  Right:', style.right);
                console.log('  Z-index:', style.zIndex);
                console.log('  Display:', style.display);
            } else {
                console.error('❌ Container NO encontrado');
            }
            
            if (button) {
                console.log('✅ Botón encontrado');
                const style = window.getComputedStyle(button);
                console.log('  Display:', style.display);
                console.log('  Visibility:', style.visibility);
                console.log('  Opacity:', style.opacity);
            } else {
                console.error('❌ Botón NO encontrado');
            }
            
            // Mostrar todos los elementos en el body
            console.log('Todos los elementos en body:', document.body.children.length);
            
            if (!container || !button) {
                alert('❌ ERROR: El widget no se cargó. Revisa la consola (F12)');
            } else {
                console.log('✅ ¡Widget cargado correctamente!');
            }
        });
    </script>
</body>
</html>
