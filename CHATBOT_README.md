# 🤖 Chatbot InventoryOS con Gemini AI

## 📋 Descripción

Asistente virtual inteligente integrado en el sistema InventoryOS que utiliza la API de Google Gemini para responder preguntas sobre el estado del inventario, ventas, alertas y más.

---

## ✨ Características

- 💬 **Chat en tiempo real** con IA conversacional
- 📊 **Contexto dinámico** basado en datos reales de la base de datos
- 🎨 **Diseño moderno** con interfaz flotante
- 🚀 **Sin dependencias complejas** - Solo PHP + cURL
- 🔒 **Seguro** - Validación de sesión integrada
- 📱 **Responsive** - Funciona en móviles y escritorio

---

## 🎯 ¿Qué puede hacer el chatbot?

El asistente tiene acceso a información actualizada sobre:

- ✅ Total de productos, variantes y marcas
- ✅ Proveedores y clientes registrados
- ✅ Estadísticas de compras y ventas
- ✅ Alertas de stock bajo o agotado
- ✅ Productos más vendidos
- ✅ Usuarios activos y roles
- ✅ Cupones activos

**Ejemplos de preguntas:**
- "¿Cuántos productos tengo en inventario?"
- "¿Hay alertas de stock?"
- "Dame un resumen de las ventas"
- "¿Cuáles son los productos más vendidos?"
- "¿Cuánto dinero hemos invertido en compras?"

---

## 🛠️ Instalación

### Paso 1: Obtener API Key de Gemini

1. Ve a [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Inicia sesión con tu cuenta de Google
3. Haz clic en **"Create API Key"**
4. Copia la API Key generada

### Paso 2: Configurar el proyecto

1. **Copia el archivo de configuración de ejemplo:**
   ```bash
   cp gemini_config.example.php gemini_config.php
   ```

2. **Edita `gemini_config.php` y pega tu API Key:**
   ```php
   define('GEMINI_API_KEY', 'TU_API_KEY_REAL_AQUI');
   ```

3. **Verifica que los archivos estén en su lugar:**
   - ✅ `chat_context.php` - Generador de contexto
   - ✅ `chat.php` - Backend del chatbot
   - ✅ `chat_widget.php` - Widget flotante
   - ✅ `gemini_config.php` - Configuración de API

### Paso 3: Incluir el widget en tus páginas

El widget ya está incluido en `principal.php`. Para agregarlo a otras páginas:

```php
<?php include 'chat_widget.php'; ?>
```

---

## 📂 Estructura de archivos

```
Market_system/
│
├── chat_context.php          # Genera el contexto del sistema
├── chat.php                  # Backend - Procesa mensajes
├── chat_widget.php           # Frontend - Widget flotante
├── gemini_config.php         # Configuración de API (NO SUBIR A GIT)
├── gemini_config.example.php # Ejemplo de configuración
├── Icono_chat_bot.png        # Icono del chatbot
└── .gitignore                # Protege archivos sensibles
```

---

## 🔧 Configuración Avanzada

### Modificar parámetros de la IA

Edita `gemini_config.php`:

```php
define('GEMINI_MAX_TOKENS', 1024);    // Longitud máxima de respuesta
define('GEMINI_TEMPERATURE', 0.7);    // Creatividad (0.0 - 1.0)
define('GEMINI_TIMEOUT', 30);         // Timeout de petición (segundos)
```

### Personalizar el contexto

Edita `chat_context.php` para agregar/quitar información del contexto:

```php
// Agregar nueva estadística
$sql_custom = "SELECT COUNT(*) as total FROM tu_tabla";
$result = $conn->query($sql_custom);
$count = $result->fetch_assoc()['total'];
$contexto .= "- Tu estadística: $count\n";
```

---

## 🎨 Personalización del Widget

### Cambiar colores

Edita `chat_widget.php` y modifica las variables CSS:

```css
background: linear-gradient(135deg, #TU_COLOR_1 0%, #TU_COLOR_2 100%);
```

### Cambiar posición

Por defecto está en la esquina inferior derecha. Para cambiar:

```css
.chatbot-container {
    bottom: 20px;  /* Cambiar a top: 20px; para arriba */
    right: 20px;   /* Cambiar a left: 20px; para izquierda */
}
```

---

## 🔒 Seguridad

- ✅ **Validación de sesión** - Solo usuarios autenticados pueden usar el chat
- ✅ **Limitación de caracteres** - Máximo 500 caracteres por mensaje
- ✅ **Escape de HTML** - Previene ataques XSS
- ✅ **API Key protegida** - No se expone en el frontend
- ✅ **Timeout configurado** - Evita peticiones colgadas

---

## 🐛 Solución de Problemas

### Error: "Por favor configura tu API Key"

**Solución:** Verifica que `gemini_config.php` existe y tiene tu API Key real.

### Error: "Error de conexión"

**Solución:** 
- Verifica tu conexión a internet
- Comprueba que cURL está habilitado en PHP
- Verifica que `curl.cainfo` está configurado en `php.ini`

### El chatbot no responde

**Solución:**
- Abre la consola del navegador (F12) y busca errores
- Verifica que `chat.php` está accesible
- Revisa los logs de PHP para errores del servidor

### "API Key inválida"

**Solución:**
- Verifica que copiaste la API Key completa
- Asegúrate de que la API Key está activa en Google AI Studio
- Revisa que no hay espacios extra al inicio o final

---

## 📊 Límites de la API Gratuita de Gemini

- **60 peticiones por minuto**
- **1,500 peticiones por día**
- **32,000 tokens por minuto**

Para uso en producción con alto tráfico, considera actualizar al plan de pago.

---

## 🚀 Mejoras Futuras (Opcional)

- [ ] Guardar historial de conversaciones en BD
- [ ] Sugerencias inteligentes basadas en preguntas frecuentes
- [ ] Modo "buscar producto" con autocompletado
- [ ] Exportar conversación como PDF
- [ ] Notificaciones push cuando hay alertas críticas
- [ ] Comandos especiales (ej: "/alertas", "/ventas")

---

## 📝 Notas Importantes

1. **NO subas `gemini_config.php` a GitHub** - Está en `.gitignore` por seguridad
2. **Comparte `gemini_config.example.php`** - Otros desarrolladores lo copiarán
3. **La API Key es personal** - Cada desarrollador debe obtener la suya
4. **Monitorea el uso** - Revisa tu cuota en Google AI Studio

---

## 🤝 Soporte

Si encuentras problemas:

1. Revisa la sección de "Solución de Problemas"
2. Verifica los logs de PHP y la consola del navegador
3. Asegúrate de que todos los archivos estén en su lugar
4. Comprueba que la base de datos tiene datos para generar contexto

---

## 📄 Licencia

Este chatbot es parte del sistema InventoryOS y sigue la misma licencia del proyecto.

---

## 🎉 ¡Listo!

El chatbot está configurado y listo para usar. Prueba hacer preguntas como:

- "¿Cuántos productos tengo?"
- "Muéstrame las alertas de stock"
- "¿Cuánto hemos vendido?"

**¡Disfruta de tu asistente virtual inteligente! 🚀**
