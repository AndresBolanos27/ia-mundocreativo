<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsappController extends Controller
{
    public function createInstance()
    {
        $apiUrl = env('EVOLUTION_API_URL', 'https://api-mundocreativo.nexruth.com');
        $apiKey = env('EVOLUTION_API_KEY'); // Necesitamos esta key del docker-compose de Evolution
        $instanceName = 'VentasAI'; // Nombre de tu instancia

        if (!$apiKey) {
            return response()->json(['error' => 'Falta EVOLUTION_API_KEY en el archivo .env'], 500);
        }

        try {
            // 1. Crear la instancia en Evolution API
            $response = Http::withHeaders([
                'apikey' => $apiKey
            ])->post("{$apiUrl}/instance/create", [
                'instanceName' => $instanceName,
                'token' => 'mundocreativotoken',
                'qrcode' => true,
                'integration' => 'WHATSAPP-BAILEYS'
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            // Si la instancia ya existe, en lugar de crearla, pedimos conectarla
            if ($response->status() === 403 || str_contains($response->body(), 'already exists')) {
                $connectResponse = Http::withHeaders([
                    'apikey' => $apiKey
                ])->get("{$apiUrl}/instance/connect/{$instanceName}");
                
                return response()->json($connectResponse->json());
            }

            return response()->json(['error' => 'Error al contactar la API', 'details' => $response->json()], $response->status());

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error de conexión', 'message' => $e->getMessage()], 500);
        }
    }

    public function connectionState()
    {
        $apiUrl = env('EVOLUTION_API_URL', 'https://api-mundocreativo.nexruth.com');
        $apiKey = env('EVOLUTION_API_KEY');
        $instanceName = 'VentasAI';

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey
            ])->get("{$apiUrl}/instance/connectionState/{$instanceName}");

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error de conexión'], 500);
        }
    }

    public function webhookState()
    {
        $apiUrl = env('EVOLUTION_API_URL', 'https://api-mundocreativo.nexruth.com');
        $apiKey = env('EVOLUTION_API_KEY');
        $instanceName = 'VentasAI';

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey
            ])->get("{$apiUrl}/webhook/find/{$instanceName}");

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al consultar webhook'], 500);
        }
    }

    public function setWebhook()
    {
        $apiUrl = env('EVOLUTION_API_URL', 'https://api-mundocreativo.nexruth.com');
        $apiKey = env('EVOLUTION_API_KEY');
        $instanceName = 'VentasAI';

        // URL real de tu servidor (donde Laravel recibirá los mensajes)
        $webhookUrl = 'https://mundocreativo.nexruth.com/api/webhook'; 

        try {
            $response = Http::withHeaders([
                'apikey' => $apiKey
            ])->post("{$apiUrl}/webhook/set/{$instanceName}", [
                'webhook' => [
                    'enabled' => true,
                    'url' => $webhookUrl,
                    'byEvents' => false,
                    'base64' => false,
                    'events' => [
                        'MESSAGES_UPSERT'
                    ]
                ]
            ]);

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al configurar webhook', 'message' => $e->getMessage()], 500);
        }
    }

    public function getConfig()
    {
        $path = storage_path('app/ai_config.json');
        if (file_exists($path)) {
            return response()->json(json_decode(file_get_contents($path), true));
        }
        return response()->json([
            'services' => '',
            'contact' => '',
            'payments' => '',
            'personality' => 'Amigable, persuasivo, profesional y conciso',
            'restrictions' => 'Si no sabes algo, responde educadamente que un asesor humano lo contactará pronto.'
        ]);
    }

    public function saveConfig(Request $request)
    {
        $data = $request->only(['services', 'contact', 'payments', 'personality', 'restrictions']);
        file_put_contents(storage_path('app/ai_config.json'), json_encode($data, JSON_PRETTY_PRINT));
        return response()->json(['status' => 'success']);
    }

    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        \Illuminate\Support\Facades\Log::info('Webhook Payload:', $payload);

        // Extraer los datos del mensaje (puede venir dentro de ['data'] o directo según configuración)
        $messageData = $payload['data'] ?? $payload ?? null;
        
        if (!$messageData || !isset($messageData['key'])) {
            return response()->json(['status' => 'ignored', 'reason' => 'No message data']);
        }

        $remoteJid = $messageData['key']['remoteJid'] ?? null;
        $fromMe = $messageData['key']['fromMe'] ?? true;

        // Ignorar mensajes enviados por nosotros mismos o que no tengan remitente válido
        if ($fromMe || !$remoteJid) {
            return response()->json(['status' => 'ignored', 'reason' => 'from_me_or_no_jid']);
        }

        // Ignorar mensajes de grupos y estados
        if (str_contains($remoteJid, '@g.us') || str_contains($remoteJid, 'status@broadcast')) {
            return response()->json(['status' => 'ignored', 'reason' => 'is_group_or_status']);
        }

        // Extraer el texto del mensaje
        $text = '';
        if (isset($messageData['message']['conversation'])) {
            $text = $messageData['message']['conversation'];
        } elseif (isset($messageData['message']['extendedTextMessage']['text'])) {
            $text = $messageData['message']['extendedTextMessage']['text'];
        }

        if (empty(trim($text))) {
            return response()->json(['status' => 'ignored', 'reason' => 'empty_or_non_text_message']);
        }

        // --- LÓGICA DE OPENAI ---
        $openaiApiKey = env('OPENAI_API_KEY');
        if (!$openaiApiKey) {
            \Illuminate\Support\Facades\Log::error('OpenAI API Key no está configurada.');
            return response()->json(['status' => 'error', 'reason' => 'missing_openai_key']);
        }

        try {
            // Load custom AI Config
            $configPath = storage_path('app/ai_config.json');
            $customConfig = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
            
            $services = $customConfig['services'] ?? 'Diseño web y marketing';
            $contact = $customConfig['contact'] ?? 'No especificado';
            $payments = $customConfig['payments'] ?? 'No especificado';
            $personality = $customConfig['personality'] ?? 'Amigable, persuasivo, profesional y conciso';
            $restrictions = $customConfig['restrictions'] ?? 'Si no sabes, responde educadamente que un asesor humano lo contactará pronto.';

            // Obtener servicios de la base de datos
            $dbServices = \App\Models\Service::all();
            $catalogList = "";
            foreach($dbServices as $srv) {
                $catalogList .= "- ID: {$srv->id} | Nombre: {$srv->name} | Desc: {$srv->description} | Horario: {$srv->schedules} | Pago: {$srv->payment_methods} | Metodología: {$srv->methodology}\n";
            }

            $servicesText = empty($catalogList) ? "No hay servicios en BD, usa: " . $services : "Catálogo Oficial de Servicios en BD:\n" . $catalogList . "\n(Usa este catálogo para ofrecer y vender)";

            $systemPrompt = "Eres el asistente de ventas virtual de MundoCreativo.\n" .
                            "Personalidad: {$personality}\n" .
                            "Otros Servicios y Valores: {$services}\n" .
                            "Catálogo de la Base de Datos:\n{$servicesText}\n" .
                            "Ubicación y Contacto: {$contact}\n" .
                            "Métodos de Pago: {$payments}\n" .
                            "Restricciones: {$restrictions}\n" .
                            "IMPORTANTE PARA ENVIAR IMÁGENES: Si ofreces o hablas de un servicio específico del catálogo, incluye exactamente la etiqueta [IMG:ID_DEL_SERVICIO] (ejemplo [IMG:5]) en cualquier parte de tu respuesta. El sistema la detectará automáticamente y enviará el folleto/imagen de ese servicio por ti.\n" .
                            "Tu objetivo es conversar con el cliente y cerrar la venta.";

            $openAiResponse = Http::withToken($openaiApiKey)
                ->timeout(30)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system', 
                            'content' => $systemPrompt
                        ],
                        [
                            'role' => 'user', 
                            'content' => $text
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 300
                ]);

            if ($openAiResponse->successful()) {
                $aiReply = $openAiResponse->json()['choices'][0]['message']['content'];

                $imageIdsToSend = [];
                if (preg_match_all('/\[IMG:(\d+)\]/i', $aiReply, $matches)) {
                    foreach($matches[1] as $matchId) {
                        $imageIdsToSend[] = $matchId;
                    }
                    $aiReply = preg_replace('/\[IMG:\d+\]/i', '', $aiReply);
                }

                // --- ENVIAR RESPUESTA VÍA EVOLUTION API ---
                $apiUrl = env('EVOLUTION_API_URL', 'https://api-mundocreativo.nexruth.com');
                $apiKey = env('EVOLUTION_API_KEY');
                $instanceName = 'VentasAI';

                // Limpiamos el remoteJid para extraer solo el número
                $number = str_replace('@s.whatsapp.net', '', $remoteJid);

                if (!empty(trim($aiReply))) {
                    $evoResponse = Http::withHeaders([
                        'apikey' => $apiKey
                    ])->post("{$apiUrl}/message/sendText/{$instanceName}", [
                        'number' => $number,
                        'text' => trim($aiReply),
                        'options' => [
                            'delay' => 1500,
                            'presence' => 'composing'
                        ]
                    ]);
                    \Illuminate\Support\Facades\Log::info('Evolution Send Response:', ['status' => $evoResponse->status(), 'body' => $evoResponse->json()]);
                }

                // Enviar imágenes si se detectaron
                foreach(array_unique($imageIdsToSend) as $srvId) {
                    $serviceObj = \App\Models\Service::find($srvId);
                    if ($serviceObj && $serviceObj->image_path) {
                        $appUrl = env('APP_URL', 'https://mundocreativo.nexruth.com');
                        $fullImageUrl = rtrim($appUrl, '/') . $serviceObj->image_path;
                        
                        $evoMediaResponse = Http::withHeaders([
                            'apikey' => $apiKey
                        ])->post("{$apiUrl}/message/sendMedia/{$instanceName}", [
                            'number' => $number,
                            'options' => [
                                'delay' => 1000,
                                'presence' => 'composing'
                            ],
                            'mediaMessage' => [
                                'mediatype' => 'image',
                                'caption' => $serviceObj->name,
                                'media' => $fullImageUrl
                            ]
                        ]);
                        \Illuminate\Support\Facades\Log::info('Evolution Send Media Response:', ['status' => $evoMediaResponse->status(), 'body' => $evoMediaResponse->json()]);
                    }
                }
            } else {
                \Illuminate\Support\Facades\Log::error('Error de OpenAI:', ['status' => $openAiResponse->status(), 'body' => $openAiResponse->json()]);
            }

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error procesando el mensaje:', ['exception' => $e->getMessage()]);
        }

        return response()->json(['status' => 'success']);
    }
}
