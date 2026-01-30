<?php
require_once 'config.php';

// Obtener slug de la URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (empty($slug)) {
    header('Location: blog.php');
    exit;
}

// Obtener post de WordPress
$api_url = '/posts?slug=' . urlencode($slug) . '&_embed';
$response = fetch_wp_api($api_url);

// Validar que existe el post
if ($response === null || empty($response) || !isset($response[0])) {
    header('HTTP/1.0 404 Not Found');
    include 'header.php';
    ?>
    <section class="py-24 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-6">
            <div class="max-w-2xl mx-auto text-center">
                <div class="bg-white p-12 shadow-lg">
                    <i class="fas fa-exclamation-triangle text-6xl text-red-600 mb-6"></i>
                    <h1 class="text-4xl font-bold mb-4 title-font uppercase text-slate-900">
                        Artículo No Encontrado
                    </h1>
                    <p class="text-lg text-gray-600 mb-6">
                        Lo sentimos, el artículo que buscas no está disponible.
                    </p>
                    <a href="/blog" class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-3 font-bold uppercase transition-colors btn-no-radius">
                        Volver al Blog
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php
    include 'footer.php';
    exit;
}

$post = $response[0];

// Obtener datos del post
$category = get_primary_category($post);
$category_color = get_category_color($category['slug']);
$featured_image = get_featured_image($post);
$image_alt = get_featured_image_alt($post);
$date = format_date($post->date);

// Meta tags dinámicos
define('PAGE_TITLE', strip_tags($post->title->rendered) . ' - GYMVIC Blog');
define('PAGE_DESCRIPTION', strip_tags(get_excerpt($post, 160)));
define('PAGE_IMAGE', $featured_image);

include 'header.php';
?>

    <!-- HERO ARTÍCULO -->
    <section class="relative h-96 flex items-center justify-center bg-slate-900 text-white">
        <div class="text-center max-w-4xl px-6">
            <span class="inline-block <?php echo $category_color; ?> text-white text-sm font-bold uppercase px-4 py-2 mb-4 btn-no-radius">
                <?php echo htmlspecialchars($category['name']); ?>
            </span>
            <h1 class="text-4xl md:text-6xl font-bold title-font uppercase leading-tight">
                <?php echo $post->title->rendered; ?>
            </h1>
            <p class="text-gray-300 mt-4">
                <i class="fas fa-calendar mr-2"></i><?php echo $date; ?>
            </p>
        </div>
    </section>

    <!-- CONTENIDO ARTÍCULO -->
    <article class="py-16 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            
            <!-- Imagen Destacada -->
            <?php if ($featured_image): ?>
            <div class="mb-12">
                <img src="<?php echo htmlspecialchars($featured_image); ?>" 
                     alt="<?php echo $image_alt; ?>" 
                     class="w-full h-auto object-cover grayscale-hover">
            </div>
            <?php endif; ?>

            <!-- Contenido del Post -->
            <div class="prose prose-lg max-w-none">
                <?php echo $post->content->rendered; ?>
            </div>

            <!-- Separador -->
            <div class="border-t-2 border-gray-200 my-12"></div>

            <!-- Tags si existen -->
            <?php if (isset($post->_embedded->{'wp:term'}[1]) && !empty($post->_embedded->{'wp:term'}[1])): ?>
            <div class="mb-8">
                <h3 class="text-xl font-bold mb-3 title-font uppercase text-slate-900">
                    <i class="fas fa-tags mr-2 text-red-600"></i>Etiquetas
                </h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($post->_embedded->{'wp:term'}[1] as $tag): ?>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 text-sm">
                            <?php echo htmlspecialchars($tag->name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- CTA Volver al Blog -->
            <div class="text-center mt-12">
                <a href="/blog" class="inline-block border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white px-10 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                    <i class="fas fa-arrow-left mr-2"></i> Ver Más Artículos
                </a>
            </div>

        </div>
    </article>

    <!-- SECCIÓN CTA -->
    <section class="py-24 bg-slate-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-8 title-font uppercase">
                Transforma Tu Cuerpo
            </h2>
            <p class="text-xl mb-10 text-gray-300">
                ¿Listo para aplicar lo que aprendiste? Únete a GYMVIC.
            </p>
            <a href="/contacto" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Empieza Hoy
            </a>
        </div>
    </section>

<?php include 'footer.php'; ?>
