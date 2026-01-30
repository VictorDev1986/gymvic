<?php
require_once 'config.php';

define('PAGE_TITLE', 'Nuestras Sedes - GYMVIC');
define('PAGE_DESCRIPTION', '3 sedes en Madrid con instalaciones de última generación. Encuentra el GYMVIC más cercano a ti.');

include 'header.php';
?>

    <!-- HERO SIMPLE -->
    <section class="relative h-96 flex items-center justify-center bg-slate-900 text-white">
        <div class="text-center max-w-3xl px-6">
            <h1 class="text-6xl md:text-7xl font-bold mb-4 title-font uppercase">
                Nuestras Sedes
            </h1>
            <p class="text-xl text-gray-300">
                Encuentra el GYMVIC más cercano a ti
            </p>
        </div>
    </section>

    <!-- INTRODUCCIÓN -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6 max-w-4xl text-center">
            <p class="text-xl text-gray-700 leading-relaxed">
                Contamos con <span class="font-bold text-red-600">3 sedes estratégicamente ubicadas</span> en Madrid para que siempre tengas un GYMVIC cerca. Todas nuestras instalaciones cuentan con equipamiento de última generación, vestuarios premium y el mismo estándar de excelencia que nos caracteriza.
            </p>
        </div>
    </section>

    <!-- SEDES DETALLADAS -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-6xl">

            <!-- Sede 1: Centro -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-32">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&h=600&fit=crop" 
                         alt="GYMVIC Centro" 
                         class="w-full h-[500px] object-cover grayscale-hover">
                    <div class="absolute top-8 left-8 bg-red-600 text-white px-6 py-3 btn-no-radius">
                        <span class="text-sm font-bold uppercase title-font">Sede Principal</span>
                    </div>
                </div>
                <div>
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        GYMVIC Centro
                    </h2>
                    <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                        Nuestra sede insignia en el corazón de Madrid. Con más de 1,500m² de instalaciones, es el espacio perfecto para entrenar con todas las comodidades. Zona de fuerza completa, área funcional amplia, y estudios especializados para clases grupales.
                    </p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Dirección</h4>
                                <p class="text-gray-600">Calle Gran Vía 45, 28013 Madrid</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-clock text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Horario</h4>
                                <p class="text-gray-600">Lun-Vie: 6:00 - 23:00</p>
                                <p class="text-gray-600">Sáb-Dom: 8:00 - 21:00</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Teléfono</h4>
                                <p class="text-gray-600">+34 912 345 678</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-dumbbell text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Servicios Exclusivos</h4>
                                <p class="text-gray-600">Sauna • Jacuzzi • Nutricionista • Fisioterapeuta</p>
                            </div>
                        </div>
                    </div>

                    <a href="/contacto" class="inline-block bg-slate-900 hover:bg-red-600 text-white px-10 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                        Visitar Esta Sede
                    </a>
                </div>
            </div>

            <!-- Sede 2: Norte -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-32">
                <div class="order-2 md:order-1">
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        GYMVIC Norte
                    </h2>
                    <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                        Ubicado en la zona norte de Madrid, cerca de transporte público y con amplio estacionamiento. Esta sede destaca por su zona de CrossFit equipada con racks olímpicos, plataformas de levantamiento y área exterior para entrenamientos funcionales.
                    </p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Dirección</h4>
                                <p class="text-gray-600">Avenida de América 88, 28028 Madrid</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-clock text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Horario</h4>
                                <p class="text-gray-600">Lun-Vie: 6:00 - 22:00</p>
                                <p class="text-gray-600">Sáb-Dom: 8:00 - 20:00</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Teléfono</h4>
                                <p class="text-gray-600">+34 913 456 789</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-dumbbell text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Servicios Exclusivos</h4>
                                <p class="text-gray-600">CrossFit Box • Parking Gratuito • Clases Especializadas</p>
                            </div>
                        </div>
                    </div>

                    <a href="/contacto" class="inline-block bg-slate-900 hover:bg-red-600 text-white px-10 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                        Visitar Esta Sede
                    </a>
                </div>
                <div class="relative order-1 md:order-2">
                    <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=800&h=600&fit=crop" 
                         alt="GYMVIC Norte" 
                         class="w-full h-[500px] object-cover grayscale-hover">
                    <div class="absolute top-8 right-8 bg-amber-500 text-white px-6 py-3 btn-no-radius">
                        <span class="text-sm font-bold uppercase title-font">Parking Gratuito</span>
                    </div>
                </div>
            </div>

            <!-- Sede 3: Sur -->
            <div class="grid md:grid-cols-2 gap-16 items-center mb-16">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=800&h=600&fit=crop" 
                         alt="GYMVIC Sur" 
                         class="w-full h-[500px] object-cover grayscale-hover">
                    <div class="absolute top-8 left-8 bg-slate-900 text-white px-6 py-3 btn-no-radius">
                        <span class="text-sm font-bold uppercase title-font">Apertura 2026</span>
                    </div>
                </div>
                <div>
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        GYMVIC Sur
                    </h2>
                    <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                        Nuestra sede más moderna y reciente. Diseñada con tecnología de última generación, incluye equipos conectados, pantallas interactivas y zona wellness completa. Ideal para quienes buscan la experiencia fitness más avanzada de Madrid.
                    </p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Dirección</h4>
                                <p class="text-gray-600">Paseo de las Delicias 120, 28045 Madrid</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-clock text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Horario</h4>
                                <p class="text-gray-600">Lun-Vie: 6:00 - 22:30</p>
                                <p class="text-gray-600">Sáb-Dom: 8:00 - 20:00</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Teléfono</h4>
                                <p class="text-gray-600">+34 914 567 890</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-dumbbell text-red-600 text-xl mt-1 mr-4 w-6"></i>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900">Servicios Exclusivos</h4>
                                <p class="text-gray-600">Zona Wellness • Equipos Smart • Piscina Climatizada</p>
                            </div>
                        </div>
                    </div>

                    <a href="/contacto" class="inline-block bg-slate-900 hover:bg-red-600 text-white px-10 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                        Visitar Esta Sede
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- COMPARATIVA RÁPIDA -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6 max-w-6xl">
            <h2 class="text-5xl md:text-6xl font-bold text-center mb-16 title-font uppercase text-slate-900">
                Todas Las Sedes Incluyen
            </h2>
            
            <div class="grid md:grid-cols-3 gap-10">
                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-users text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        Entrenadores Certificados
                    </h3>
                    <p class="text-gray-600">
                        Personal altamente cualificado en todas las sedes
                    </p>
                </div>

                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-wifi text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        WiFi Premium
                    </h3>
                    <p class="text-gray-600">
                        Conexión de alta velocidad gratuita
                    </p>
                </div>

                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-shower text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        Vestuarios Premium
                    </h3>
                    <p class="text-gray-600">
                        Duchas, lockers y amenidades completas
                    </p>
                </div>

                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-calendar-alt text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        Clases Grupales
                    </h3>
                    <p class="text-gray-600">
                        Programación variada incluida en tu membresía
                    </p>
                </div>

                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-key text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        Acceso Multisede
                    </h3>
                    <p class="text-gray-600">
                        Entrena en cualquiera de nuestras 3 ubicaciones
                    </p>
                </div>

                <div class="text-center">
                    <div class="bg-red-600 text-white w-20 h-20 flex items-center justify-center mx-auto mb-6 btn-no-radius">
                        <i class="fas fa-mobile-alt text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3 title-font uppercase text-slate-900">
                        App Móvil
                    </h3>
                    <p class="text-gray-600">
                        Reserva clases y monitorea tu progreso
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN CTA -->
    <section class="py-24 bg-slate-900 text-white">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-8 title-font uppercase">
                Visita Tu Sede Más Cercana
            </h2>
            <p class="text-xl mb-10 text-gray-300">
                Agenda un tour gratuito y conoce nuestras instalaciones.
            </p>
            <a href="/contacto" class="inline-block bg-red-600 hover:bg-red-700 text-white px-12 py-5 text-lg font-bold uppercase transition-colors btn-no-radius">
                Agendar Tour
            </a>
        </div>
    </section>

<?php include 'footer.php'; ?>
