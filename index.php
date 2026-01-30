<?php
require_once 'config.php';

define('PAGE_TITLE', 'GYMVIC - Transforma Tu Físico Con Entrenamiento Profesional');
define('PAGE_DESCRIPTION', 'Centro de entrenamiento funcional, fuerza y acondicionamiento físico. Transforma tu cuerpo con profesionales certificados.');

include 'header.php';
?>

    <!-- HERO SECTION -->
    <section class="relative h-screen flex items-center justify-center text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920') center/cover no-repeat;">
        <div class="text-center max-w-4xl px-6">
            <p class="uppercase text-amber-500 tracking-widest text-sm font-semibold mb-4 title-font">
                Disciplina • Constancia • Resultados
            </p>
            <h1 class="text-6xl md:text-8xl font-bold mb-6 title-font uppercase leading-tight">
                Transforma Tu Cuerpo
            </h1>
            <p class="text-xl md:text-2xl mb-10 text-gray-300 font-light max-w-2xl mx-auto">
                Entrenamiento personalizado con profesionales certificados. Resultados reales para personas comprometidas con su transformación física.
            </p>
            <a href="contacto.php" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Empieza Hoy
            </a>
        </div>
    </section>

    <!-- SECCIÓN FILOSOFÍA -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6 max-w-4xl text-center">
            <h2 class="text-5xl md:text-6xl font-bold mb-10 title-font uppercase text-slate-900">
                Nuestra Filosofía
            </h2>
            <p class="text-lg md:text-xl text-gray-700 mb-6 leading-relaxed">
                En GYMVIC creemos que la transformación física va más allá del ejercicio. Es un proceso integral que combina disciplina, técnica correcta y acompañamiento profesional constante. Cada entrenamiento está diseñado para desafiarte y llevarte al siguiente nivel, respetando tu ritmo y objetivos personales.
            </p>
            <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
                Somos una comunidad de atletas, principiantes y entusiastas del fitness que comparten una meta común: superar sus límites. Con instalaciones de primer nivel y entrenadores certificados, te garantizamos resultados sostenibles que transformarán no solo tu cuerpo, sino tu mentalidad.
            </p>
        </div>
    </section>

    <!-- SECCIÓN PROGRAMAS -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-5xl md:text-6xl font-bold text-center mb-16 title-font uppercase text-slate-900">
                Nuestros Programas
            </h2>
            <div class="grid md:grid-cols-3 gap-10">
                
                <!-- Programa 1 -->
                <div class="group">
                    <div class="relative overflow-hidden mb-6">
                        <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&h=800&fit=crop" 
                             alt="Entrenamiento Funcional" 
                             class="w-full h-96 object-cover grayscale-hover">
                        <div class="absolute top-6 left-6 text-8xl font-bold text-white opacity-20 title-font">
                            01
                        </div>
                    </div>
                    <h3 class="text-3xl font-bold mb-4 title-font uppercase text-slate-900">
                        Entrenamiento Funcional
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Movimientos naturales que mejoran tu desempeño diario. Desarrolla fuerza real, movilidad y coordinación con ejercicios que trabajan múltiples grupos musculares simultáneamente.
                    </p>
                </div>

                <!-- Programa 2 -->
                <div class="group">
                    <div class="relative overflow-hidden mb-6">
                        <img src="https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=600&h=800&fit=crop" 
                             alt="Fuerza y Musculación" 
                             class="w-full h-96 object-cover grayscale-hover">
                        <div class="absolute top-6 left-6 text-8xl font-bold text-white opacity-20 title-font">
                            02
                        </div>
                    </div>
                    <h3 class="text-3xl font-bold mb-4 title-font uppercase text-slate-900">
                        Fuerza y Musculación
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Construye masa muscular y potencia con programas periodizados. Técnicas avanzadas de levantamiento y progresiones personalizadas para maximizar tu desarrollo físico.
                    </p>
                </div>

                <!-- Programa 3 -->
                <div class="group">
                    <div class="relative overflow-hidden mb-6">
                        <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=600&h=800&fit=crop" 
                             alt="Cardio & HIIT" 
                             class="w-full h-96 object-cover grayscale-hover">
                        <div class="absolute top-6 left-6 text-8xl font-bold text-white opacity-20 title-font">
                            03
                        </div>
                    </div>
                    <h3 class="text-3xl font-bold mb-4 title-font uppercase text-slate-900">
                        Cardio & HIIT
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Quema grasa y mejora tu resistencia cardiovascular con entrenamientos de alta intensidad. Sesiones explosivas que aceleran tu metabolismo y optimizan tu composición corporal.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- SECCIÓN GALERÍA PREVIEW -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl md:text-6xl font-bold mb-4 title-font uppercase text-slate-900">
                    Entrena Con Nosotros
                </h2>
                <p class="text-xl text-gray-600">
                    Instalaciones modernas y ambiente motivador
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-12">
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 1" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1574680096145-d05b474e2155?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 2" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 3" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1549060279-7e168fcee0c2?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 4" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1550345332-09e3ac987658?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 5" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
                <div class="overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=400&h=400&fit=crop" 
                         alt="Entrenamiento 6" 
                         class="w-full h-64 object-cover grayscale-hover transform hover:scale-110 transition-transform duration-500">
                </div>
            </div>

            <div class="text-center">
                <a href="/blog" class="inline-block border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white px-10 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                    Ver Más Entrenamientos
                </a>
            </div>
        </div>
    </section>

    <!-- SECCIÓN CTA -->
    <section class="py-24 bg-slate-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-8 title-font uppercase">
                Tu Transformación Comienza Hoy
            </h2>
            <p class="text-xl mb-10 text-gray-300">
                No esperes más. Da el primer paso hacia la mejor versión de ti mismo.
            </p>
            <a href="contacto.php" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Únete Ahora
            </a>
        </div>
    </section>

<?php include 'footer.php'; ?>
