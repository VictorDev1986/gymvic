# GYMVIC - Sitio Web PHP + WordPress REST API

Sitio web profesional para gimnasio GYMVIC con integración de WordPress vía REST API para el blog.

## 🏗️ Arquitectura

- **Frontend**: PHP 7.4+ con Tailwind CSS
- **CMS**: WordPress (Headless) en `cms.gymvic.com`
- **Blog**: Consumo de WordPress REST API
- **URLs**: Limpias vía .htaccess

## 📁 Estructura de Archivos

```
gym/
├── config.php              # Configuración y funciones helpers
├── header.php              # Header compartido
├── footer.php              # Footer compartido
├── index.php               # Página inicio
├── servicios.php           # Programas de entrenamiento
├── sedes.php               # Ubicaciones
├── blog.php                # Blog (WordPress API)
├── articulo.php            # Post individual (WordPress API)
├── contacto.php            # Formulario de contacto
├── .htaccess               # URLs limpias
└── wordpress-.htaccess     # Bloqueo frontend WordPress
```

## 🚀 Instalación

### 1. Configurar WordPress (cms.gymvic.com)

**Instalar WordPress:**
```bash
# Instalar WordPress en cms.gymvic.com
# Versión recomendada: 6.4+
```

**Configurar Permalinks:**
- Ir a `Ajustes > Enlaces Permanentes`
- Seleccionar: `Nombre de la entrada`
- Guardar cambios

**Crear Categorías:**
```
- Entrenamiento (slug: entrenamiento)
- Nutrición (slug: nutricion)
- Motivación (slug: motivacion)
```

**Bloquear Frontend:**
```bash
# Copiar wordpress-.htaccess a la raíz de WordPress
cp wordpress-.htaccess /ruta/a/cms.gymvic.com/.htaccess
```

**Configurar CORS (opcional pero recomendado):**

Agregar en `wp-config.php` o en un plugin:

```php
// Permitir CORS para la API
header('Access-Control-Allow-Origin: https://gymvic.com');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');
```

### 2. Configurar Sitio Principal (gymvic.com)

**Subir archivos:**
```bash
# Subir todos los archivos PHP a la raíz del dominio
scp -r * usuario@servidor:/ruta/a/gymvic.com/
```

**Configurar URLs en config.php:**
```php
// Editar config.php línea 6
define('WP_API_URL', 'https://cms.gymvic.com/wp-json/wp/v2');

// Línea 9
define('SITE_URL', 'https://gymvic.com');
```

**Activar .htaccess:**
```bash
# Verificar que mod_rewrite esté habilitado
sudo a2enmod rewrite
sudo systemctl restart apache2

# Verificar permisos
chmod 644 .htaccess
```

**Probar URLs limpias:**
```
✅ https://gymvic.com/index (en lugar de index.php)
✅ https://gymvic.com/blog
✅ https://gymvic.com/blog/titulo-articulo
```

## 📝 Crear Contenido en WordPress

### Crear un Post:

1. Ir a `Entradas > Añadir nueva`
2. Título: "5 Ejercicios Para Construir Fuerza Funcional"
3. Contenido: Escribir artículo completo
4. **Imagen Destacada**: Obligatorio (se muestra en el grid)
5. **Categoría**: Seleccionar (Entrenamiento/Nutrición/Motivación)
6. **Extracto**: Agregar resumen breve
7. Publicar

### Verificar API:

```bash
# Probar endpoint
curl https://cms.gymvic.com/wp-json/wp/v2/posts?_embed
```

Debería retornar JSON con los posts.

## 🎨 Personalización

### Cambiar Colores:

Editar clases Tailwind en archivos PHP:
- `bg-red-600` → Color principal (rojo)
- `bg-slate-900` → Color oscuro
- `bg-amber-500` → Color acento

### Modificar Meta Tags:

Editar en cada archivo PHP:
```php
define('PAGE_TITLE', 'Título personalizado');
define('PAGE_DESCRIPTION', 'Descripción personalizada');
```

### Agregar Open Graph Image por defecto:

```php
// En config.php línea 15
define('DEFAULT_OG_IMAGE', SITE_URL . '/assets/og-image.jpg');
```

Subir imagen a `/assets/og-image.jpg` (1200x630px recomendado)

## 🔧 Configuración Avanzada

### Cache de API (Opcional):

Para mejorar rendimiento, agregar en `config.php`:

```php
function fetch_wp_api_cached($endpoint) {
    $cache_file = 'cache/' . md5($endpoint) . '.json';
    $cache_time = 3600; // 1 hora
    
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $cache_time) {
        return json_decode(file_get_contents($cache_file));
    }
    
    $data = fetch_wp_api($endpoint);
    if ($data) {
        file_put_contents($cache_file, json_encode($data));
    }
    return $data;
}
```

Crear directorio cache:
```bash
mkdir cache
chmod 755 cache
```

### Procesamiento de Formulario de Contacto:

Editar `contacto.php` en la sección de procesamiento:

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
    
    // Enviar email
    $to = 'info@gymvic.com';
    $subject = 'Nueva solicitud de asesoría - GYMVIC';
    $message = "Nombre: $nombre\nEmail: $email\nTeléfono: $telefono";
    $headers = 'From: noreply@gymvic.com';
    
    if (mail($to, $subject, $message, $headers)) {
        $form_submitted = true;
    } else {
        $form_error = true;
    }
}
```

## 🛡️ Seguridad

### WordPress:

1. **Actualizar regularmente** WordPress, plugins y themes
2. **Usuarios fuertes**: Contraseñas de 16+ caracteres
3. **Límitar intentos de login**: Plugin Limit Login Attempts
4. **Firewall**: Plugin Wordfence o similar
5. **Backups automáticos**: UpdraftPlus o similar

### Frontend PHP:

1. **Validar inputs**: Usar `filter_input()`
2. **Escapar outputs**: Usar `htmlspecialchars()`
3. **HTTPS**: Certificado SSL obligatorio
4. **Headers de seguridad**: Ya configurados en .htaccess

## 📊 SEO

### Configurar WordPress SEO:

Instalar **Yoast SEO** o **Rank Math**:
- Configurar meta títulos y descripciones
- Generar sitemap.xml en WordPress
- Configurar breadcrumbs

### Agregar Schema.org:

En `articulo.php` antes de `</head>`:

```php
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "<?php echo strip_tags($post->title->rendered); ?>",
  "image": "<?php echo $featured_image; ?>",
  "datePublished": "<?php echo $post->date; ?>",
  "author": {
    "@type": "Organization",
    "name": "GYMVIC"
  }
}
</script>
```

## 🐛 Troubleshooting

### Error: "Posts no cargan en blog.php"

1. Verificar que WordPress esté accesible:
   ```bash
   curl https://cms.gymvic.com/wp-json/wp/v2/posts
   ```

2. Verificar `config.php` tiene la URL correcta

3. Ver logs de error:
   ```php
   // Agregar al inicio de blog.php para debug
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

### Error: URLs limpias no funcionan

1. Verificar mod_rewrite:
   ```bash
   apache2ctl -M | grep rewrite
   ```

2. Verificar AllowOverride en Apache:
   ```apache
   <Directory /var/www/html>
       AllowOverride All
   </Directory>
   ```

3. Reiniciar Apache:
   ```bash
   sudo systemctl restart apache2
   ```

### Error 404 en artículos

Verificar que el slug en la URL coincida con el slug en WordPress.

## 📱 Testing

### URLs a probar:

```
✅ https://gymvic.com
✅ https://gymvic.com/servicios
✅ https://gymvic.com/sedes
✅ https://gymvic.com/blog
✅ https://gymvic.com/blog/articulo-de-prueba
✅ https://gymvic.com/contacto
```

### Responsive:

Probar en:
- Mobile (375px)
- Tablet (768px)
- Desktop (1920px)

## 🚀 Performance

### Optimizaciones recomendadas:

1. **Imágenes**: Comprimir con TinyPNG o similar
2. **CDN**: Cloudflare para assets estáticos
3. **Cache**: Habilitar en servidor (Redis/Memcached)
4. **Minificar**: CSS/JS (aunque Tailwind CDN ya está optimizado)

## 📞 Soporte

Para problemas o dudas:
- Email: dev@gymvic.com
- Documentación WordPress API: https://developer.wordpress.org/rest-api/

---

## ✅ Checklist de Deployment

- [ ] WordPress instalado y configurado
- [ ] Categorías creadas (Entrenamiento, Nutrición, Motivación)
- [ ] Al menos 3 posts de prueba publicados
- [ ] Frontend subido y config.php configurado
- [ ] .htaccess funcionando (URLs limpias)
- [ ] Frontend de WordPress bloqueado
- [ ] SSL/HTTPS configurado
- [ ] Formulario de contacto testeado
- [ ] Blog cargando posts correctamente
- [ ] Artículos individuales funcionando
- [ ] Meta tags y Open Graph configurados
- [ ] Responsive testeado en todos los dispositivos

**¡Sitio listo para producción!** 🎉
