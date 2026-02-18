# WooCommerce Krayin UTM Addon

Este es un plugin addon para `woocommerce-krayin-crm` que añade capacidades de rastreo de marketing (UTM).

## 🚀 Funcionalidades

1.  **Captura Automática (Frontend):**
    *   Detecta parámetros UTM en la URL (`utm_source`, `utm_medium`, `utm_campaign`, etc.).
    *   Los guarda en cookies del navegador por **30 días**.
    *   Soporta navegación cruzada (el usuario puede navegar por varias páginas antes de comprar).

2.  **Almacenamiento (Backend):**
    *   Al finalizar una compra en WooCommerce, lee las cookies.
    *   Guarda los datos como **Meta Data del Pedido**:
        *   `_krayin_utm_source`
        *   `_krayin_utm_medium`
        *   `_krayin_utm_campaign`
        *   `_krayin_utm_term`
        *   `_krayin_utm_content`

3.  **Integración con Krayin:**
    *   El plugin principal (`woocommerce-krayin-crm`) detecta automáticamente estos meta fields.
    *   Convierte los datos en **Etiquetas (Tags)** en Krayin: `#Source:Google`, `#Medium:CPC`.
    *   Añade un resumen de atribución en la descripción del Lead.

## 📦 Instalación

1.  Sube la carpeta `woocommerce-krayin-utm-addon` al directorio `/wp-content/plugins/`.
2.  Activa el plugin desde el administrador de WordPress via WP CLI.
    ```bash
    wp plugin activate woocommerce-krayin-utm-addon
    ```

## ⚙️ Configuración

No requiere configuración. Funciona "Out of the Box" al activarse.
Para desactivar el rastreo, simplemente desactiva este plugin.
