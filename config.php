<?php
/**
 * Configuración GYMVIC
 */

// URL de WordPress API
define('WP_API_URL', 'https://cms.carolsublimados.shop/wp-json/wp/v2');

// URL del sitio
define('SITE_URL', 'https://gymvic.com');

// Configuración general
define('SITE_NAME', 'GYMVIC');
define('SITE_DESCRIPTION', 'Centro de entrenamiento funcional, fuerza y acondicionamiento físico');

// Meta tags por defecto
define('DEFAULT_OG_IMAGE', SITE_URL . '/assets/og-image.jpg');

/**
 * Obtener datos de la API de WordPress
 */
function fetch_wp_api($endpoint) {
    $url = WP_API_URL . $endpoint;
    
    // Configurar contexto para timeout
    $context = stream_context_create([
        'http' => [
            'timeout' => 10,
            'header' => 'User-Agent: GYMVIC/1.0'
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        error_log("Error fetching API: " . $url);
        return null;
    }
    
    return json_decode($response);
}

/**
 * Obtener imagen destacada del post
 */
function get_featured_image($post) {
    if (isset($post->_embedded->{'wp:featuredmedia'}[0]->source_url)) {
        return $post->_embedded->{'wp:featuredmedia'}[0]->source_url;
    }
    return 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=600&h=800&fit=crop';
}

/**
 * Obtener alt de imagen destacada
 */
function get_featured_image_alt($post) {
    if (isset($post->_embedded->{'wp:featuredmedia'}[0]->alt_text)) {
        return htmlspecialchars($post->_embedded->{'wp:featuredmedia'}[0]->alt_text);
    }
    return htmlspecialchars($post->title->rendered ?? 'Imagen del artículo');
}

/**
 * Obtener categoría principal del post
 */
function get_primary_category($post) {
    if (isset($post->_embedded->{'wp:term'}[0][0]->name)) {
        return [
            'name' => $post->_embedded->{'wp:term'}[0][0]->name,
            'slug' => $post->_embedded->{'wp:term'}[0][0]->slug
        ];
    }
    return ['name' => 'Entrenamiento', 'slug' => 'entrenamiento'];
}

/**
 * Obtener color de categoría
 */
function get_category_color($slug) {
    $colors = [
        'entrenamiento' => 'bg-red-600',
        'nutricion' => 'bg-amber-500',
        'motivacion' => 'bg-slate-700'
    ];
    return $colors[$slug] ?? 'bg-red-600';
}

/**
 * Formatear fecha
 */
function format_date($date_string) {
    $date = new DateTime($date_string);
    return $date->format('d/m/Y');
}

/**
 * Generar excerpt personalizado
 */
function get_excerpt($post, $length = 150) {
    if (isset($post->excerpt->rendered)) {
        $excerpt = strip_tags($post->excerpt->rendered);
        if (strlen($excerpt) > $length) {
            $excerpt = substr($excerpt, 0, $length) . '...';
        }
        return $excerpt;
    }
    return '';
}

/**
 * Sanitizar output
 */
function safe_html($html) {
    return $html;
}

/**
 * Obtener página actual para navegación
 */
function get_current_page() {
    $page = basename($_SERVER['PHP_SELF'], '.php');
    return $page;
}
