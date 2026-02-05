<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Display the landing page
     */
    public function index()
    {
        $services = [
            [
                'icon' => 'bi-sun',
                'title' => 'Fotovoltaico',
                'description' => 'Progettazione e installazione di impianti fotovoltaici per la produzione di energia pulita e rinnovabile.',
                'color' => '#f39c12'
            ],
            [
                'icon' => 'bi-lightning-charge',
                'title' => 'Elettrico',
                'description' => 'Materiale elettrico civile e industriale di alta qualità per ogni esigenza impiantistica.',
                'color' => '#3498db'
            ],
            [
                'icon' => 'bi-droplet',
                'title' => 'Idraulica',
                'description' => 'Soluzioni complete per impianti idraulici residenziali e commerciali.',
                'color' => '#1abc9c'
            ],
            [
                'icon' => 'bi-thermometer-half',
                'title' => 'Termoidraulica',
                'description' => 'Sistemi di riscaldamento e raffreddamento efficienti per il massimo comfort.',
                'color' => '#e74c3c'
            ],
            [
                'icon' => 'bi-snow',
                'title' => 'Climatizzazione',
                'description' => 'Impianti di climatizzazione per ambienti residenziali e commerciali.',
                'color' => '#9b59b6'
            ],
            [
                'icon' => 'bi-lightbulb',
                'title' => 'Illuminazione',
                'description' => 'Soluzioni illuminotecniche moderne ed efficienti per ogni ambiente.',
                'color' => '#f1c40f'
            ],
            [
                'icon' => 'bi-gear',
                'title' => 'Automazione',
                'description' => 'Sistemi domotici e di automazione per edifici intelligenti.',
                'color' => '#34495e'
            ],
            [
                'icon' => 'bi-camera-video',
                'title' => 'Videosorveglianza',
                'description' => 'Sistemi di videosorveglianza professionali per la sicurezza di casa e azienda.',
                'color' => '#2c3e50'
            ],
            [
                'icon' => 'bi-telephone',
                'title' => 'Videocitofonia',
                'description' => 'Sistemi videocitofonici moderni per il controllo degli accessi.',
                'color' => '#16a085'
            ],
            [
                'icon' => 'bi-shield-lock',
                'title' => 'Antintrusione',
                'description' => 'Sistemi di allarme e antintrusione per proteggere i tuoi spazi.',
                'color' => '#c0392b'
            ],
            [
                'icon' => 'bi-house-gear',
                'title' => 'Ristrutturazione',
                'description' => 'Servizi completi di ristrutturazione per rinnovare i tuoi ambienti.',
                'color' => '#8e44ad'
            ],
            [
                'icon' => 'bi-graph-up-arrow',
                'title' => 'Efficientamento Energetico',
                'description' => 'Soluzioni per migliorare l\'efficienza energetica e ridurre i consumi.',
                'color' => '#27ae60'
            ]
        ];

        $companyInfo = [
            'name' => 'L.S.C. Srl',
            'group' => 'Gruppo Brontenergy',
            'address' => 'Viale John Kennedy, Zona Artigianale',
            'city' => '95034 BRONTE (CT)',
            'phone' => '095 693353',
            'mobile' => '348 3443003',
            'email' => 'lscsrl.elettroingros3@gmail.com',
            'vat' => '04554790875',
            'lat' => '37.7847',
            'lng' => '14.8336'
        ];

        return view('home', compact('services', 'companyInfo'));
    }

    /**
     * Handle contact form submission
     */
    public function sendContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'privacy' => 'required|accepted'
        ], [
            'name.required' => 'Il nome è obbligatorio.',
            'email.required' => 'L\'email è obbligatoria.',
            'email.email' => 'Inserisci un\'email valida.',
            'subject.required' => 'L\'oggetto è obbligatorio.',
            'message.required' => 'Il messaggio è obbligatorio.',
            'privacy.required' => 'Devi accettare la privacy policy.',
            'privacy.accepted' => 'Devi accettare la privacy policy.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Store contact in session or send email
        // For now, we'll just return success
        // In production, configure mail settings in .env and use:
        // Mail::to('lscsrl.elettroingros3@gmail.com')->send(new ContactMail($request->all()));

        return response()->json([
            'success' => true,
            'message' => 'Messaggio inviato con successo! Ti risponderemo al più presto.'
        ]);
    }

    /**
     * Display privacy policy page
     */
    public function privacy()
    {
        return view('privacy');
    }
}
