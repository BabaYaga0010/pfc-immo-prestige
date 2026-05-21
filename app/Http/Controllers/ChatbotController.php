<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $msg = strtolower($request->message);

        // 🧠 SMART KEYWORDS DETECTION
        $isGreeting = str_contains($msg, 'salam') || str_contains($msg, 'bonjour');
        $isPrice = str_contains($msg, 'prix') || str_contains($msg, 'ثمن') || str_contains($msg, 'budget');
        $isHouse = str_contains($msg, 'maison') || str_contains($msg, 'bien') || str_contains($msg, 'دار') || str_contains($msg, 'appartement');

        $cities = ['rabat', 'casablanca', 'tanger', 'marrakech', 'fes'];
        $foundCity = null;

        foreach ($cities as $city) {
            if (str_contains($msg, $city)) {
                $foundCity = $city;
                break;
            }
        }

        // 👋 GREETING
        if ($isGreeting) {
            return response()->json([
                'reply' => "وعليكم السلام 👋 أنا مساعد ImmoPrestige، نقدر نعاونك تلقى دار أو شقة"
            ]);
        }

        // 🏙 CITY SEARCH
        if ($foundCity) {

            $biens = Bien::where('adresse', 'LIKE', "%$foundCity%")
                ->latest()
                ->take(5)
                ->get();

            if ($biens->count() == 0) {
                return response()->json([
                    'reply' => "ما لقيتش عقارات فـ $foundCity 😅"
                ]);
            }

            $text = "🏙 عقارات فـ " . ucfirst($foundCity) . ":\n";

            foreach ($biens as $b) {
                $text .= "• {$b->titre} - {$b->prix} DH\n";
            }

            return response()->json([
                'reply' => $text
            ]);
        }

        // 💰 PRICE MODE
        if ($isPrice) {

            $biens = Bien::orderBy('prix', 'asc')->take(3)->get();

            $text = "💰 أرخص العروض:\n";

            foreach ($biens as $b) {
                $text .= "• {$b->titre} - {$b->prix} DH\n";
            }

            return response()->json([
                'reply' => $text
            ]);
        }

        // 🏠 GENERAL BIENS
        if ($isHouse) {

            $biens = Bien::latest()->take(5)->get();

            $text = "🏠 آخر العقارات:\n";

            foreach ($biens as $b) {
                $text .= "• {$b->titre} - {$b->prix} DH\n";
            }

            return response()->json([
                'reply' => $text
            ]);
        }

        // 🤖 DEFAULT AI STYLE RESPONSE
        return response()->json([
            'reply' => "🤖 ما فهمتش مزيان... ولكن نقدر نعاونك فـ:
🏠 العقارات
💰 الأسعار
📍 المدن (Rabat, Casa...)"
        ]);
    }
}