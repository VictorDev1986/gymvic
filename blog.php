<?php
require_once 'config.php';

define('PAGE_TITLE', 'Blog Fitness - GYMVIC');
define('PAGE_DESCRIPTION', 'Artículos sobre entrenamiento, nutrición y motivación para alcanzar tus metas fitness.');

include 'header.php';

// Obtener posts de WordPress
$api_url = '/posts?_embed&per_page=9';
$posts = fetch_wp_api($api_url);
?>

    <!-- HERO SIMPLE -->
    <section class="relative h-96 flex items-center justify-center bg-slate-900 text-white">
        <div class="text-center max-w-3xl px-6">
            <h1 class="text-6xl md:text-7xl font-bold mb-4 title-font uppercase">
                Blog Fitness
            </h1>
            <p class="text-xl text-gray-300">
                Entrenamiento, nutrición y motivación para alcanzar tus metas
            </p>
        </div>
    </section>

    <!-- GRID POSTS -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            
            <?php if ($posts === null || empty($posts)): ?>
                <!-- Mensaje de error elegante -->
                <div class="max-w-2xl mx-auto text-center">
                    <div class="bg-white p-12 shadow-lg">
                        <i class="fas fa-exclamation-circle text-6xl text-amber-500 mb-6"></i>
                        <h2 class="text-3xl font-bold mb-4 title-font uppercase text-slate-900">
                            Contenido Temporalmente No Disponible
                        </h2>
                        <p class="text-lg text-gray-600 mb-6">
                            Estamos actualizando nuestro contenido. Por favor, vuelve pronto para ver nuestros últimos artículos sobre fitness, nutrición y entrenamiento.
                        </p>
                        <a href="/" class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-3 text-sm font-bold uppercase transition-colors btn-no-radius">
                            Volver al Inicio
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid md:grid-cols-3 gap-10">
                    <?php foreach ($posts as $post): 
                        $category = get_primary_category($post);
                        $category_color = get_category_color($category['slug']);
                        $featured_image = get_featured_image($post);
                        $image_alt = get_featured_image_alt($post);
                        $excerpt = get_excerpt($post);
                        $post_url = 'blog/' . $post->slug;
                        $date = format_date($post->date);
                    ?>
                        <!-- Post Card -->
                        <article class="bg-white overflow-hidden hover:shadow-2xl transition-shadow duration-300">
                            <div class="overflow-hidden">
                                <a href="<?php echo $post_url; ?>">
                                    <img src="<?php echo htmlspecialchars($featured_image); ?>" 
                                         alt="<?php echo $image_alt; ?>" 
                                         class="w-full h-80 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                                </a>
                            </div>
                            <div class="p-6">
                                <span class="inline-block <?php echo $category_color; ?> text-white text-xs font-bold uppercase px-3 py-1 mb-3 btn-no-radius">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </span>
                                <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                                    <a href="<?php echo $post_url; ?>" class="hover:text-red-600 transition-colors">
                                        <?php echo $post->title->rendered; ?>
                                    </a>
                                </h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    <?php echo htmlspecialchars($excerpt); ?>
                                </p>
                                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                    <span><i class="fas fa-calendar mr-2"></i><?php echo $date; ?></span>
                                </div>
                                <a href="<?php echo $post_url; ?>" class="text-red-600 hover:text-red-700 font-bold uppercase text-sm inline-flex items-center">
                                    Leer Más <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- SECCIÓN CTA -->
    <section class="py-24 bg-slate-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-8 title-font uppercase">
                Empieza Tu Transformación
            </h2>
            <p class="text-xl mb-10 text-gray-300">
                No solo leas sobre fitness, vívelo. Únete a GYMVIC hoy.
            </p>
            <a href="/contacto" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Contactar Ahora
            </a>
        </div>
    </section>

<?php include 'footer.php'; ?>
