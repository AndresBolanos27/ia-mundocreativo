<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MundoCreativo AI - Automatización</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white" x-data="whatsappConnect()">
    
    <!-- Navbar -->
    <nav class="border-b border-slate-800 bg-slate-900/50 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-500/30">
                        MC
                    </div>
                    <span class="font-bold text-xl tracking-tight">MundoCreativo <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">AI</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="flex items-center gap-2 text-sm text-emerald-400 bg-emerald-400/10 px-3 py-1.5 rounded-full border border-emerald-400/20">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Sistema Online
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Background Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-500/20 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 max-w-4xl w-full">
            <div class="text-center mb-12 animate-fade-in-up">
                <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight mb-6">
                    Automatiza WhatsApp con <br class="hidden sm:block"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">Inteligencia Artificial</span>
                </h1>
                <p class="text-lg text-slate-400 max-w-2xl mx-auto">
                    Conecta tu número, configura tu agente de IA y empieza a cerrar ventas en piloto automático. Todo gestionado desde tu servidor VPS.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <!-- Card 1: Instancia -->
                <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-8 backdrop-blur-sm hover:border-indigo-500/50 transition-all duration-300 hover:shadow-[0_0_30px_-5px_rgba(99,102,241,0.2)] hover:-translate-y-1">
                    <div :class="isConnected ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-indigo-500/10 border-indigo-500/20 text-indigo-400'" class="w-12 h-12 rounded-xl flex items-center justify-center mb-6 border transition-colors">
                        <svg x-show="!isConnected" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                        <svg x-show="isConnected" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white" x-text="isConnected ? '1. WhatsApp Conectado' : '1. Conectar WhatsApp'"></h3>
                    <p class="text-slate-400 text-sm mb-6" x-text="isConnected ? 'Tu número está vinculado correctamente. La IA ya puede enviar y recibir mensajes.' : 'Vincula tu número escaneando el código QR para que el sistema pueda enviar y recibir mensajes.'"></p>
                    
                    <button x-show="!isConnected" @click="connectInstance" class="w-full bg-slate-700 hover:bg-slate-600 text-white font-medium py-2.5 px-4 rounded-xl transition-colors flex justify-center items-center gap-2">
                        Configurar Instancia
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </button>
                    
                    <div x-show="isConnected" style="display: none;" class="w-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-medium py-2.5 px-4 rounded-xl flex justify-center items-center gap-2">
                        <span class="relative flex h-2 w-2 mr-1">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Instancia Activa
                    </div>
                </div>

                <!-- Card 2: Webhook -->
                <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-8 backdrop-blur-sm hover:border-purple-500/50 transition-all duration-300 hover:shadow-[0_0_30px_-5px_rgba(168,85,247,0.2)] hover:-translate-y-1">
                    <div :class="webhookSet ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-purple-500/10 border-purple-500/20 text-purple-400'" class="w-12 h-12 rounded-xl flex items-center justify-center mb-6 border transition-colors">
                        <svg x-show="!webhookSet" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <svg x-show="webhookSet" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white" x-text="webhookSet ? '2. Webhook Configurado' : '2. Configurar Webhooks'"></h3>
                    <p class="text-slate-400 text-sm mb-6" x-text="webhookSet ? 'Laravel ya está escuchando los mensajes entrantes de tu WhatsApp en tiempo real.' : 'Escucha los mensajes entrantes en tiempo real para luego enviarlos a la Inteligencia Artificial (OpenAI).'"></p>
                    
                    <button x-show="!webhookSet" @click="setupWebhook" :disabled="!isConnected || webhookLoading" :class="(!isConnected || webhookLoading) ? 'opacity-50 cursor-not-allowed bg-slate-700' : 'bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-600/20'" class="w-full text-white font-medium py-2.5 px-4 rounded-xl transition-colors flex justify-center items-center gap-2">
                        <span x-show="!webhookLoading" x-text="!isConnected ? 'Conecta WhatsApp Primero' : 'Vincular Webhook'"></span>
                        <span x-show="webhookLoading" style="display: none;">Configurando...</span>
                        <svg x-show="!webhookLoading" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </button>

                    <div x-show="webhookSet" style="display: none;" class="w-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-medium py-2.5 px-4 rounded-xl flex justify-center items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        Webhook Activo
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Card 3: Configurar IA -->
                <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-8 backdrop-blur-sm hover:border-pink-500/50 transition-all duration-300 hover:shadow-[0_0_30px_-5px_rgba(236,72,153,0.2)] hover:-translate-y-1 flex flex-col">
                    <div class="bg-pink-500/10 border-pink-500/20 text-pink-400 w-12 h-12 rounded-xl flex items-center justify-center mb-6 border transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.428-1.428L13.5 18.75l1.183-.394a2.25 2.25 0 001.428-1.428l.394-1.183.394 1.183a2.25 2.25 0 001.428 1.428l1.183.394-1.183.394a2.25 2.25 0 00-1.428 1.428z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white">3. Configurar IA</h3>
                    <p class="text-slate-400 text-sm mb-6 flex-grow">Define la personalidad, servicios, métodos de pago y reglas de tu asistente virtual.</p>
                    
                    <button @click="showPromptModal = true" class="w-full bg-pink-600 hover:bg-pink-500 shadow-lg shadow-pink-600/20 text-white font-medium py-2.5 px-4 rounded-xl transition-colors flex justify-center items-center gap-2 mt-auto">
                        Editar Comportamiento
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.89 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.89l12.683-12.683z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.862 4.487" /></svg>
                    </button>
                </div>

                <!-- Card 4: Servicios DB -->
                <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-8 backdrop-blur-sm hover:border-amber-500/50 transition-all duration-300 hover:shadow-[0_0_30px_-5px_rgba(245,158,11,0.2)] hover:-translate-y-1 flex flex-col h-full">
                    <div class="bg-amber-500/10 border-amber-500/20 text-amber-400 w-12 h-12 rounded-xl flex items-center justify-center mb-6 border transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white">4. Mis Servicios y Cursos</h3>
                    <p class="text-slate-400 text-sm mb-6 flex-grow">Gestiona tu catálogo de servicios en la base de datos para que la IA los ofrezca con precisión y envíe imágenes.</p>
                    
                    <button @click="showServicesModal = true" class="w-full bg-amber-600 hover:bg-amber-500 shadow-lg shadow-amber-600/20 text-white font-medium py-2.5 px-4 rounded-xl transition-colors flex justify-center items-center gap-2 mt-auto">
                        Gestionar Catálogo (<span x-text="services.length"></span>)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-800 py-6 text-center text-slate-500 text-sm relative z-10">
        <p>MundoCreativo AI &copy; 2024. Desarrollado con Laravel & Evolution API.</p>
    </footer>

    <!-- Modal para escanear QR -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Overlay -->
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 transition-opacity bg-slate-900/80 backdrop-blur-sm" aria-hidden="true" @click="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Contenido del Modal -->
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6 relative">
                
                <button @click="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="sm:flex sm:items-start">
                    <div class="w-full text-center mt-3 sm:mt-0 sm:text-left">
                        <h3 class="text-xl leading-6 font-medium text-white mb-4" id="modal-title">
                            Conectar WhatsApp
                        </h3>
                        <div class="mt-2 flex flex-col items-center justify-center p-6 bg-slate-900/50 rounded-xl border border-slate-700/50 min-h-[250px]">
                            
                            <!-- Loading State -->
                            <div x-show="loading" class="flex flex-col items-center justify-center space-y-4">
                                <svg class="animate-spin h-10 w-10 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="text-sm text-slate-400">Generando código QR...</p>
                            </div>

                            <!-- Error State -->
                            <div x-show="error" class="text-center" style="display: none;">
                                <div class="w-12 h-12 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                </div>
                                <p class="text-sm text-red-400" x-text="error"></p>
                            </div>

                            <!-- QR Code State -->
                            <div x-show="!loading && !error && qrCode" class="text-center" style="display: none;">
                                <div class="bg-white p-2 rounded-xl inline-block shadow-lg mb-4">
                                    <img :src="qrCode" alt="Código QR de WhatsApp" class="w-48 h-48 object-contain rounded-lg">
                                </div>
                                <p class="text-sm text-slate-400">Abre WhatsApp en tu teléfono, ve a Dispositivos Vinculados y escanea este código.</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Configurar IA -->
    <div x-show="showPromptModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-prompt-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Overlay -->
            <div x-show="showPromptModal" x-transition.opacity class="fixed inset-0 transition-opacity bg-slate-900/80 backdrop-blur-sm" aria-hidden="true" @click="showPromptModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Contenido del Modal -->
            <div x-show="showPromptModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-6 relative">
                
                <button @click="showPromptModal = false" class="absolute top-4 right-4 text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="sm:flex sm:items-start w-full">
                    <div class="w-full text-left mt-3 sm:mt-0">
                        <h3 class="text-xl leading-6 font-medium text-white mb-4 flex items-center gap-2" id="modal-prompt-title">
                            Configurar Inteligencia Artificial
                        </h3>
                        
                        <form @submit.prevent="saveConfig" class="space-y-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">1. Servicios y Valores</label>
                                <textarea x-model="aiConfig.services" rows="2" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-colors" placeholder="Ej: Diseño web $500, Marketing $300..."></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">2. Ubicación y Contacto</label>
                                <input type="text" x-model="aiConfig.contact" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-colors" placeholder="Ej: Bogotá, Colombia. Correo: info@mundocreativo.com">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">3. Métodos de Pago</label>
                                <input type="text" x-model="aiConfig.payments" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-colors" placeholder="Ej: Nequi, Daviplata, Bancolombia, PayPal...">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">4. Personalidad</label>
                                <input type="text" x-model="aiConfig.personality" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-colors" placeholder="Ej: Amigable, persuasivo, profesional y conciso">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1">5. Restricciones</label>
                                <textarea x-model="aiConfig.restrictions" rows="2" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-colors" placeholder="Ej: No dar descuentos, no inventar servicios, si no sabes decir que un humano contestará..."></textarea>
                            </div>
                            
                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" @click="showPromptModal = false" class="bg-slate-700 hover:bg-slate-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">Cancelar</button>
                                <button type="submit" :disabled="savingConfig" class="bg-pink-600 hover:bg-pink-500 text-white font-medium py-2 px-6 rounded-lg transition-colors flex items-center gap-2">
                                    <span x-show="!savingConfig">Guardar Configuración</span>
                                    <span x-show="savingConfig">Guardando...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Servicios -->
    <div x-show="showServicesModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-services-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Overlay -->
            <div x-show="showServicesModal" x-transition.opacity class="fixed inset-0 transition-opacity bg-slate-900/80 backdrop-blur-sm" aria-hidden="true" @click="showServicesModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Contenido del Modal -->
            <div x-show="showServicesModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block px-4 pt-5 pb-4 text-left align-bottom transition-all transform bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full sm:p-6 relative max-h-[90vh] overflow-y-auto">
                
                <button @click="showServicesModal = false" class="absolute top-4 right-4 text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="sm:flex sm:items-start w-full">
                    <div class="w-full text-left mt-3 sm:mt-0">
                        <h3 class="text-xl leading-6 font-medium text-white mb-6 flex items-center justify-between" id="modal-services-title">
                            <span>Catálogo de Servicios y Cursos</span>
                            <button @click="showServiceForm = !showServiceForm" class="text-sm bg-indigo-500/20 text-indigo-400 hover:bg-indigo-500/30 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                                <span x-text="showServiceForm ? 'Cerrar Formulario' : '+ Nuevo Servicio'"></span>
                            </button>
                        </h3>

                        <!-- Formulario para nuevo servicio -->
                        <div x-show="showServiceForm" x-collapse class="mb-8 bg-slate-900/50 p-5 rounded-xl border border-slate-700/50">
                            <form @submit.prevent="saveService" class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Nombre del Servicio/Curso *</label>
                                        <input type="text" x-model="newService.name" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Imagen (Folleto/Banner)</label>
                                        <input type="file" x-ref="serviceImage" accept="image/*" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-slate-400 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-500/10 file:text-amber-400 hover:file:bg-amber-500/20 cursor-pointer">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Descripción</label>
                                        <textarea x-model="newService.description" rows="2" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Horarios</label>
                                        <input type="text" x-model="newService.schedules" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Métodos de Pago Específicos</label>
                                        <input type="text" x-model="newService.payment_methods" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Metodología (Presencial, Virtual, etc.)</label>
                                        <input type="text" x-model="newService.methodology" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                                    </div>
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit" :disabled="savingService" class="bg-amber-600 hover:bg-amber-500 text-white font-medium py-2 px-6 rounded-lg transition-colors flex items-center gap-2">
                                        <span x-show="!savingService">Guardar Servicio</span>
                                        <span x-show="savingService">Guardando...</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Lista de servicios -->
                        <div class="space-y-3">
                            <p x-show="services.length === 0" class="text-slate-400 text-center py-8">No has agregado ningún servicio aún.</p>
                            <template x-for="svc in services" :key="svc.id">
                                <div class="bg-slate-900/30 border border-slate-700 rounded-xl p-4 flex gap-4 items-start">
                                    <div x-show="svc.image_path" class="shrink-0">
                                        <img :src="svc.image_path" class="w-20 h-20 object-cover rounded-lg border border-slate-700">
                                    </div>
                                    <div x-show="!svc.image_path" class="shrink-0 w-20 h-20 bg-slate-800 rounded-lg border border-slate-700 flex items-center justify-center text-slate-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                    </div>
                                    
                                    <div class="flex-grow">
                                        <h4 class="text-lg font-medium text-white" x-text="svc.name"></h4>
                                        <p class="text-sm text-slate-400 mt-1" x-text="svc.description"></p>
                                        <div class="flex flex-wrap gap-2 mt-3">
                                            <span x-show="svc.schedules" class="text-xs bg-slate-800 text-slate-300 px-2 py-1 rounded-md border border-slate-700" x-text="'Horario: ' + svc.schedules"></span>
                                            <span x-show="svc.methodology" class="text-xs bg-slate-800 text-slate-300 px-2 py-1 rounded-md border border-slate-700" x-text="'Metodología: ' + svc.methodology"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="shrink-0">
                                        <button @click="deleteService(svc.id)" class="text-red-400 hover:text-red-300 hover:bg-red-400/10 p-2 rounded-lg transition-colors" title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function whatsappConnect() {
            return {
                showModal: false,
                loading: false,
                qrCode: null,
                error: null,
                isConnected: false,
                checkInterval: null,
                closeModal() {
                    this.showModal = false;
                    if (this.checkInterval) {
                        clearInterval(this.checkInterval);
                        this.checkInterval = null;
                    }
                },
                startPolling() {
                    if (!this.checkInterval) {
                        this.checkInterval = setInterval(() => {
                            this.checkConnection();
                        }, 3000);
                    }
                },
                async checkConnection() {
                    try {
                        const response = await fetch('/whatsapp/connection-state');
                        const data = await response.json();
                        if (data.instance && data.instance.state === 'open') {
                            this.isConnected = true;
                            this.closeModal();
                        }
                    } catch (e) {
                        console.error('Error verificando conexión:', e);
                    }
                },
                async loadConfig() {
                    try {
                        const response = await fetch('/whatsapp/get-config');
                        if (response.ok) {
                            this.aiConfig = await response.json();
                        }
                    } catch (e) {
                        console.error('Error cargando config:', e);
                    }
                },
                async init() {
                    try {
                        await this.checkConnection();
                        this.loadConfig();
                        this.loadServices();
                        
                        const webhRes = await fetch('/whatsapp/webhook-state');
                        const webhData = await webhRes.json();
                        if (webhData && webhData.url && webhData.enabled) {
                            this.webhookSet = true;
                        }
                    } catch (e) {
                        console.error('Error verificando estado:', e);
                    }
                },
                async connectInstance() {
                    this.showModal = true;
                    this.loading = true;
                    this.error = null;
                    this.qrCode = null;

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/whatsapp/create-instance', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            }
                        });
                        
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.error || 'Ocurrió un error al conectar con Evolution API');
                        }

                        if (data.qrcode && data.qrcode.base64) {
                            this.qrCode = data.qrcode.base64;
                            this.startPolling();
                        } else if (data.base64) {
                            this.qrCode = data.base64;
                            this.startPolling();
                        } else {
                            this.error = "No se recibió un QR. Es posible que la instancia ya esté conectada a un número.";
                        }
                    } catch (err) {
                        this.error = err.message;
                    } finally {
                        this.loading = false;
                    }
                },
                webhookLoading: false,
                webhookSet: false,
                async setupWebhook() {
                    if (!this.isConnected) return;
                    this.webhookLoading = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/whatsapp/set-webhook', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            }
                        });
                        
                        if (response.ok) {
                            this.webhookSet = true;
                        } else {
                            alert('Hubo un error al configurar el webhook.');
                        }
                    } catch (e) {
                        alert('Hubo un error al configurar el webhook: ' + e.message);
                    } finally {
                        this.webhookLoading = false;
                    }
                },
                showPromptModal: false,
                savingConfig: false,
                aiConfig: {
                    services: '',
                    contact: '',
                    payments: '',
                    personality: '',
                    restrictions: ''
                },
                async saveConfig() {
                    this.savingConfig = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/whatsapp/save-config', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify(this.aiConfig)
                        });
                        if (response.ok) {
                            this.showPromptModal = false;
                            alert('Configuración guardada correctamente.');
                        } else {
                            alert('Hubo un error al guardar la configuración.');
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Error al conectar con el servidor.');
                    } finally {
                        this.savingConfig = false;
                    }
                },
                
                // --- SERVICES LOGIC ---
                showServicesModal: false,
                showServiceForm: false,
                savingService: false,
                services: [],
                newService: {
                    name: '',
                    description: '',
                    schedules: '',
                    payment_methods: '',
                    methodology: ''
                },
                async loadServices() {
                    try {
                        const response = await fetch('/whatsapp/services');
                        if (response.ok) {
                            this.services = await response.json();
                        }
                    } catch (e) {
                        console.error('Error cargando servicios:', e);
                    }
                },
                async saveService() {
                    this.savingService = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const formData = new FormData();
                        
                        Object.keys(this.newService).forEach(key => {
                            if (this.newService[key]) formData.append(key, this.newService[key]);
                        });

                        const fileInput = this.$refs.serviceImage;
                        if (fileInput.files.length > 0) {
                            formData.append('image', fileInput.files[0]);
                        }

                        const response = await fetch('/whatsapp/services', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': token
                            },
                            body: formData
                        });

                        if (response.ok) {
                            await this.loadServices();
                            // Reset form
                            this.newService = { name: '', description: '', schedules: '', payment_methods: '', methodology: '' };
                            if(fileInput) fileInput.value = '';
                            this.showServiceForm = false;
                        } else {
                            alert('Hubo un error al guardar el servicio.');
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Error al conectar con el servidor.');
                    } finally {
                        this.savingService = false;
                    }
                },
                async deleteService(id) {
                    if (!confirm('¿Seguro que deseas eliminar este servicio?')) return;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/whatsapp/services/' + id, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': token
                            }
                        });
                        if (response.ok) {
                            await this.loadServices();
                        }
                    } catch (e) {
                        console.error('Error eliminando servicio:', e);
                    }
                }
            }
        }
    </script>
</body>
</html>
