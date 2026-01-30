<?php
require_once 'config.php';

define('PAGE_TITLE', 'Programas de Entrenamiento - GYMVIC');
define('PAGE_DESCRIPTION', 'Descubre nuestros programas especializados: Entrenamiento Funcional, Fuerza y Musculación, Cardio & HIIT. Profesionales certificados y resultados garantizados.');

include 'header.php';
?>

    <!-- HERO SIMPLE -->
    <section class="relative h-96 flex items-center justify-center bg-slate-900 text-white">
        <div class="text-center">
            <h1 class="text-6xl md:text-7xl font-bold title-font uppercase">
                Programas de Entrenamiento
            </h1>
        </div>
    </section>

    <!-- PROGRAMAS DETALLADOS -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-6xl">

            <!-- Programa 1: Entrenamiento Funcional -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-32">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&h=1000&fit=crop" 
                         alt="Entrenamiento Funcional" 
                         class="w-full h-[600px] object-cover grayscale-hover">
                    <div class="absolute top-8 left-8 text-9xl font-bold text-white opacity-20 title-font">
                        01
                    </div>
                </div>
                <div>
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        Entrenamiento Funcional
                    </h2>
                    <p class="text-xl text-gray-700 mb-6 leading-relaxed">
                        El entrenamiento funcional se centra en movimientos naturales que imitan las actividades de la vida diaria. Este programa está diseñado para mejorar tu fuerza, movilidad, equilibrio y coordinación de forma integral.
                    </p>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        A diferencia de los ejercicios de aislamiento tradicionales, trabajamos con patrones de movimiento multiarticulares que activan múltiples grupos musculares simultáneamente. Esto no solo te hace más fuerte, sino también más eficiente y resistente a lesiones.
                    </p>
                    <h3 class="text-2xl font-bold mb-4 title-font uppercase text-slate-900">
                        Beneficios Clave
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Mejora de la fuerza aplicable a situaciones reales</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Aumento de la movilidad y flexibilidad articular</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Prevención de lesiones mediante patrones de movimiento correctos</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Desarrollo de la estabilidad del core y postura</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Entrenamientos versátiles con kettlebells, TRX y peso corporal</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Programa 2: Fuerza y Musculación -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-32">
                <div class="order-2 md:order-1">
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        Fuerza y Musculación
                    </h2>
                    <p class="text-xl text-gray-700 mb-6 leading-relaxed">
                        Si tu objetivo es construir masa muscular, aumentar tu fuerza máxima y transformar tu composición corporal, este programa de musculación periodizada está diseñado específicamente para ti.
                    </p>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Utilizamos técnicas avanzadas de entrenamiento con pesas libres y máquinas especializadas. Cada fase del programa está cuidadosamente estructurada para optimizar la hipertrofia muscular, el desarrollo de fuerza y la recuperación adecuada. Nuestros entrenadores certificados te guiarán en la técnica correcta de cada levantamiento para maximizar resultados y minimizar riesgos.
                    </p>
                    <h3 class="text-2xl font-bold mb-4 title-font uppercase text-slate-900">
                        Beneficios Clave
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Aumento significativo de masa muscular magra</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Incremento de la fuerza máxima y potencia explosiva</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Mejora del metabolismo basal y quema de grasa</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Programación periodizada para progreso constante</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Técnicas avanzadas: drop sets, supersets, clusters</span>
                        </li>
                    </ul>
                </div>
                <div class="relative order-1 md:order-2">
                    <img src="https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=800&h=1000&fit=crop" 
                         alt="Fuerza y Musculación" 
                         class="w-full h-[600px] object-cover grayscale-hover">
                    <div class="absolute top-8 right-8 text-9xl font-bold text-white opacity-20 title-font">
                        02
                    </div>
                </div>
            </div>

            <!-- Programa 3: Cardio & HIIT -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-16">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=800&h=1000&fit=crop" 
                         alt="Cardio & HIIT" 
                         class="w-full h-[600px] object-cover grayscale-hover">
                    <div class="absolute top-8 left-8 text-9xl font-bold text-white opacity-20 title-font">
                        03
                    </div>
                </div>
                <div>
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        Cardio & HIIT
                    </h2>
                    <p class="text-xl text-gray-700 mb-6 leading-relaxed">
                        El programa de entrenamiento de alta intensidad por intervalos (HIIT) está diseñado para quemar grasa de forma acelerada, mejorar tu resistencia cardiovascular y optimizar tu composición corporal en el menor tiempo posible.
                    </p>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Combina ráfagas explosivas de ejercicio de alta intensidad con períodos cortos de recuperación activa. Este método ha demostrado ser superior al cardio tradicional para la pérdida de grasa, preservando la masa muscular y acelerando el metabolismo hasta 48 horas después del entrenamiento (efecto EPOC).
                    </p>
                    <h3 class="text-2xl font-bold mb-4 title-font uppercase text-slate-900">
                        Beneficios Clave
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Quema acelerada de grasa corporal y definición muscular</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Mejora significativa de la capacidad cardiovascular</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Metabolismo elevado hasta 48 horas post-entrenamiento</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Sesiones intensas de 30-45 minutos máxima eficiencia</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-red-600 mt-1 mr-3"></i>
                            <span class="text-gray-700">Variedad constante: sprints, burpees, box jumps y más</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- SECCIÓN CTA -->
    <section class="py-24 bg-slate-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-8 title-font uppercase">
                Elige Tu Programa Ideal
            </h2>
            <p class="text-xl mb-10 text-gray-300">
                Nuestros entrenadores te ayudarán a encontrar el programa perfecto para tus objetivos.
            </p>
            <a href="/contacto" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Agenda Tu Asesoría
            </a>
        </div>
    </section>

<?php include 'footer.php'; ?>
