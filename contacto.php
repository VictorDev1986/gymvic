<?php
require_once 'config.php';

define('PAGE_TITLE', 'Contacto - GYMVIC');
define('PAGE_DESCRIPTION', 'Únete a GYMVIC. Agenda tu asesoría inicial gratuita y comienza tu transformación hoy.');

// Procesar formulario si se envía
$form_submitted = false;
$form_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aquí puedes procesar el formulario
    // Por ahora solo mostramos mensaje de éxito
    $form_submitted = true;
}

include 'header.php';
?>

    <!-- HERO SIMPLE -->
    <section class="relative h-96 flex items-center justify-center bg-slate-900 text-white">
        <div class="text-center">
            <h1 class="text-6xl md:text-7xl font-bold title-font uppercase">
                Empieza Hoy
            </h1>
        </div>
    </section>

    <!-- LAYOUT 2 COLUMNAS -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6 max-w-6xl">
            
            <?php if ($form_submitted): ?>
                <!-- Mensaje de éxito -->
                <div class="max-w-2xl mx-auto mb-12">
                    <div class="bg-green-50 border-2 border-green-500 p-8 text-center">
                        <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                        <h2 class="text-3xl font-bold mb-3 title-font uppercase text-slate-900">
                            ¡Solicitud Enviada!
                        </h2>
                        <p class="text-lg text-gray-700">
                            Gracias por contactarnos. Nuestro equipo se pondrá en contacto contigo en menos de 24 horas.
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="grid md:grid-cols-2 gap-16">

                <!-- COLUMNA IZQUIERDA: Información -->
                <div>
                    <h2 class="text-5xl font-bold mb-6 title-font uppercase text-slate-900">
                        Únete a GYMVIC
                    </h2>
                    <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                        El primer paso es el más importante. Completa el formulario y nuestro equipo se pondrá en contacto contigo en menos de 24 horas para agendar tu asesoría inicial gratuita.
                    </p>
                    <p class="text-lg text-gray-600 mb-12 leading-relaxed">
                        Durante esta sesión evaluaremos tu nivel actual, discutiremos tus objetivos y diseñaremos un plan de entrenamiento personalizado. Sin compromisos, sin presiones, solo información valiosa para comenzar tu transformación.
                    </p>

                    <div class="space-y-6">
                        <h3 class="text-3xl font-bold title-font uppercase text-slate-900 mb-6">
                            Información de Contacto
                        </h3>

                        <div class="flex items-start">
                            <div class="bg-red-600 text-white w-12 h-12 flex items-center justify-center btn-no-radius mr-4 flex-shrink-0">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900 mb-1">Email</h4>
                                <p class="text-gray-600">info@gymvic.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-red-600 text-white w-12 h-12 flex items-center justify-center btn-no-radius mr-4 flex-shrink-0">
                                <i class="fas fa-phone text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900 mb-1">Teléfono</h4>
                                <p class="text-gray-600">+34 912 345 678</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-red-600 text-white w-12 h-12 flex items-center justify-center btn-no-radius mr-4 flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900 mb-1">Ubicación</h4>
                                <p class="text-gray-600">Calle Fitness 123, 28001 Madrid, España</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-red-600 text-white w-12 h-12 flex items-center justify-center btn-no-radius mr-4 flex-shrink-0">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg text-slate-900 mb-1">Horarios</h4>
                                <p class="text-gray-600">Lunes a Viernes: 6:00 - 22:00</p>
                                <p class="text-gray-600">Sábados: 8:00 - 20:00</p>
                                <p class="text-gray-600">Domingos: 9:00 - 15:00</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- COLUMNA DERECHA: Formulario -->
                <div class="bg-white p-10 shadow-xl">
                    <h3 class="text-3xl font-bold mb-8 title-font uppercase text-slate-900">
                        Solicita Tu Asesoría Gratuita
                    </h3>

                    <form action="" method="POST" class="space-y-6">
                        
                        <!-- Nombre -->
                        <div>
                            <label for="nombre" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Nombre Completo *
                            </label>
                            <input type="text" 
                                   id="nombre" 
                                   name="nombre" 
                                   required 
                                   class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors"
                                   placeholder="Juan Pérez">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Email *
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors"
                                   placeholder="tu@email.com">
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <label for="telefono" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Teléfono *
                            </label>
                            <input type="tel" 
                                   id="telefono" 
                                   name="telefono" 
                                   required 
                                   class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors"
                                   placeholder="+34 600 000 000">
                        </div>

                        <!-- Objetivo -->
                        <div>
                            <label for="objetivo" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Objetivo Principal *
                            </label>
                            <select id="objetivo" 
                                    name="objetivo" 
                                    required 
                                    class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors">
                                <option value="">Selecciona tu objetivo</option>
                                <option value="perder-peso">Perder Peso y Definir</option>
                                <option value="ganar-musculo">Ganar Masa Muscular</option>
                                <option value="fuerza">Aumentar Fuerza</option>
                                <option value="resistencia">Mejorar Resistencia</option>
                                <option value="funcional">Entrenamiento Funcional</option>
                                <option value="general">Acondicionamiento General</option>
                            </select>
                        </div>

                        <!-- Nivel -->
                        <div>
                            <label for="nivel" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Nivel de Experiencia *
                            </label>
                            <select id="nivel" 
                                    name="nivel" 
                                    required 
                                    class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors">
                                <option value="">Selecciona tu nivel</option>
                                <option value="principiante">Principiante (Sin experiencia)</option>
                                <option value="basico">Básico (Menos de 1 año)</option>
                                <option value="intermedio">Intermedio (1-3 años)</option>
                                <option value="avanzado">Avanzado (Más de 3 años)</option>
                            </select>
                        </div>

                        <!-- Mensaje -->
                        <div>
                            <label for="mensaje" class="block text-sm font-bold text-gray-700 mb-2 uppercase">
                                Cuéntanos Más (Opcional)
                            </label>
                            <textarea id="mensaje" 
                                      name="mensaje" 
                                      rows="5" 
                                      class="w-full px-4 py-3 border-2 border-gray-300 btn-no-radius focus:border-red-600 transition-colors resize-none"
                                      placeholder="Comparte cualquier información adicional que consideres relevante: lesiones previas, disponibilidad horaria, expectativas específicas..."></textarea>
                        </div>

                        <!-- Botón Submit -->
                        <button type="submit" 
                                class="w-full bg-slate-900 hover:bg-red-600 text-white px-8 py-4 text-lg font-bold uppercase transition-colors btn-no-radius">
                            Enviar Solicitud
                        </button>

                        <p class="text-sm text-gray-500 text-center">
                            Al enviar este formulario aceptas nuestra política de privacidad. Responderemos en menos de 24 horas.
                        </p>

                    </form>
                </div>

            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
