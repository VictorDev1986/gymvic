<?php
if (!defined('PAGE_TITLE')) define('PAGE_TITLE', 'GYMVIC - Transforma Tu Físico Con Entrenamiento Profesional');
if (!defined('PAGE_DESCRIPTION')) define('PAGE_DESCRIPTION', 'Centro de entrenamiento funcional, fuerza y acondicionamiento físico. Transforma tu cuerpo con profesionales certificados.');
if (!defined('CURRENT_PAGE')) define('CURRENT_PAGE', get_current_page());

$page_url = SITE_URL . '/' . (CURRENT_PAGE == 'index' ? '' : CURRENT_PAGE);
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo PAGE_TITLE; ?></title>
    <meta name="description" content="<?php echo PAGE_DESCRIPTION; ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo PAGE_TITLE; ?>">
    <meta property="og:description" content="<?php echo PAGE_DESCRIPTION; ?>">
    <meta property="og:image" content="<?php echo defined('PAGE_IMAGE') ? PAGE_IMAGE : DEFAULT_OG_IMAGE; ?>">
    <meta property="og:url" content="<?php echo $page_url; ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="GYMVIC">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo PAGE_TITLE; ?>">
    <meta name="twitter:description" content="<?php echo PAGE_DESCRIPTION; ?>">
    <meta name="twitter:image" content="<?php echo defined('PAGE_IMAGE') ? PAGE_IMAGE : DEFAULT_OG_IMAGE; ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .title-font {
            font-family: 'Oswald', sans-serif;
        }
        .grayscale-hover {
            filter: grayscale(100%);
            transition: filter 0.4s ease;
        }
        .grayscale-hover:hover {
            filter: grayscale(0%);
        }
        .btn-no-radius {
            border-radius: 0;
        }
        #menu-toggle {
            display: none;
        }
        #menu-toggle:checked ~ .mobile-menu {
            max-height: 500px;
            opacity: 1;
        }
        .mobile-menu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
        }
        /* Estilos para contenido de WordPress */
        .prose {
            max-width: 65ch;
            margin-left: auto;
            margin-right: auto;
        }
        .prose p {
            margin-bottom: 1.25em;
            line-height: 1.75;
        }
        .prose h2 {
            font-size: 2em;
            margin-top: 2em;
            margin-bottom: 1em;
            font-weight: 700;
        }
        .prose h3 {
            font-size: 1.5em;
            margin-top: 1.6em;
            margin-bottom: 0.6em;
            font-weight: 600;
        }
        .prose ul, .prose ol {
            margin-bottom: 1.25em;
            padding-left: 1.625em;
        }
        .prose li {
            margin-bottom: 0.5em;
        }
        .prose strong {
            font-weight: 600;
            color: #1e293b;
        }
        .prose a {
            color: #dc2626;
            text-decoration: underline;
        }
        .prose a:hover {
            color: #991b1b;
        }
        .prose img {
            margin-top: 2em;
            margin-bottom: 2em;
            border-radius: 0;
        }
        .prose blockquote {
            border-left: 4px solid #dc2626;
            padding-left: 1em;
            font-style: italic;
            margin: 1.6em 0;
            color: #475569;
        }
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- HEADER -->
    <header class="sticky top-0 z-50 bg-black shadow-lg">
        <div class="container mx-auto px-6 py-5">
            <input type="checkbox" id="menu-toggle" />
            <div class="flex justify-between items-center">
                <div class="logo">
                    <a href="/" class="text-3xl font-bold uppercase text-slate-100 title-font tracking-wider">
                        GYMVIC
                    </a>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="<?php echo CURRENT_PAGE == 'index' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium">Inicio</a>
                    <a href="/servicios" class="<?php echo CURRENT_PAGE == 'servicios' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium">Programas</a>
                    <a href="/sedes" class="<?php echo CURRENT_PAGE == 'sedes' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium">Sedes</a>
                    <a href="/blog" class="<?php echo CURRENT_PAGE == 'blog' || CURRENT_PAGE == 'articulo' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium">Blog</a>
                    <a href="/contacto" class="<?php echo CURRENT_PAGE == 'contacto' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium">Contacto</a>
                </nav>
                <div class="md:hidden">
                    <label for="menu-toggle" class="text-gray-300 text-2xl cursor-pointer">
                        <i class="fas fa-bars"></i>
                    </label>
                </div>
            </div>
            <nav class="mobile-menu md:hidden bg-black">
                <div class="flex flex-col space-y-4 py-6">
                    <a href="/" class="<?php echo CURRENT_PAGE == 'index' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium text-lg">Inicio</a>
                    <a href="/servicios" class="<?php echo CURRENT_PAGE == 'servicios' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium text-lg">Programas</a>
                    <a href="/sedes" class="<?php echo CURRENT_PAGE == 'sedes' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium text-lg">Sedes</a>
                    <a href="/blog" class="<?php echo CURRENT_PAGE == 'blog' || CURRENT_PAGE == 'articulo' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium text-lg">Blog</a>
                    <a href="/contacto" class="<?php echo CURRENT_PAGE == 'contacto' ? 'text-red-600' : 'text-gray-300 hover:text-red-600'; ?> transition-colors font-medium text-lg">Contacto</a>
                </div>
            </nav>
        </div>
    </header>
