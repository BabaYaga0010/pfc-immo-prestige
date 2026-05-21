<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnonceCnt;
use App\Http\Controllers\BienCnt;
use App\Http\Controllers\ImageCnt;
use App\Http\Controllers\RendezVousCnt;
use App\Http\Controllers\UtilisateurCnt;
use App\Http\Controllers\AuthCnt;
use App\Http\Controllers\ChatbotController;
// ================================
// ROUTES PUBLIQUES
// ================================
Route::get('/', function () {
   $biens = \App\Models\Bien::whereHas('annonce', function($q) {
    $q->where('statut', 'publiee');
})->orderBy('idBiens', 'desc')->take(6)->get();
    $totalBiens = \App\Models\Annonce::where('statut', 'publiee')->count();
    $totalAnnonces = \App\Models\Annonce::count();
    $totalClients = \App\Models\Utilisateur::where('role', 'client')->count();
    return view('home', compact('biens', 'totalBiens', 'totalAnnonces', 'totalClients'));
});

// Auth
Route::get('/login', [AuthCnt::class, 'showLogin'])->name('login');
Route::post('/login', [AuthCnt::class, 'login']);
Route::get('/logout', [AuthCnt::class, 'logout'])->name('logout');
Route::get('/register', [AuthCnt::class, 'showRegister']);
Route::post('/register', [AuthCnt::class, 'register']);

// Page Annonces — publique
Route::get('/annonces', function () {
    $query = \App\Models\Annonce::with('bien')
            ->where('statut', 'publiee');

    if (request('type')) {
        $query->where('type', request('type'));
    }

    if (request('disponible') !== null && request('disponible') !== '') {
        $query->where('disponible', request('disponible'));
    }

    if (request('categorie')) {
        $query->whereHas('bien', function($q) {
            $q->where('categorie', request('categorie'));
        });
    }

    if (request('ville')) {
        $query->whereHas('bien', function($q) {
            $q->where('adresse', 'LIKE', '%' . request('ville') . '%');
        });
    }

    if (request('prix_min')) {
        $query->whereHas('bien', function($q) {
            $q->where('prix', '>=', request('prix_min'));
        });
    }

    if (request('prix_max')) {
        $query->whereHas('bien', function($q) {
            $q->where('prix', '<=', request('prix_max'));
        });
    }

    $annonces = $query->orderBy('idAnnonce', 'desc')->get();
    $totalAnnonces = \App\Models\Annonce::count();

    return view('annonces', compact('annonces', 'totalAnnonces'));
});

// ================================
// ADMIN SEULEMENT
// ================================
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $biens = \App\Models\Bien::orderBy('idBiens', 'desc')->get();
        $annonces = \App\Models\Annonce::orderBy('idAnnonce', 'desc')->get();
        $utilisateurs = \App\Models\Utilisateur::orderBy('id', 'desc')->get();
        $rendezvous = \App\Models\RendezVous::orderBy('idRdv', 'desc')->get();
        $totalBiens = $biens->count();
        $totalAnnonces = $annonces->count();
        $totalClients = \App\Models\Utilisateur::where('role', 'client')->count();
        $totalRdv = $rendezvous->count();
        return view('dashboard.admin', compact(
            'biens', 'annonces', 'utilisateurs',
            'rendezvous', 'totalBiens', 'totalAnnonces',
            'totalClients', 'totalRdv'
        ));
    });

    Route::prefix('utilisateurs')->group(function () {
        Route::get('/', [UtilisateurCnt::class, 'index']);
        Route::get('/create', [UtilisateurCnt::class, 'create']);
        Route::post('/', [UtilisateurCnt::class, 'store']);
        Route::get('/{id}', [UtilisateurCnt::class, 'show']);
        Route::get('/{id}/edit', [UtilisateurCnt::class, 'edit']);
        Route::put('/{id}', [UtilisateurCnt::class, 'update']);
        Route::delete('/{id}', [UtilisateurCnt::class, 'destroy']);
    });

    Route::post('/admin/annonces/{id}/publier', function($id) {
    $annonce = \App\Models\Annonce::findOrFail($id);
    $annonce->update([
        'statut'          => 'publiee',
        'disponible'      => true,
        'datePublication' => now()->format('Y-m-d'),
        'id_admin'        => session('user_id'),
    ]);
    return redirect('/admin/dashboard')->with('success', 'Annonce publiée !');
    });

    Route::post('/admin/annonces/{id}/rejeter', function($id) {
    $annonce = \App\Models\Annonce::findOrFail($id);
    $annonce->update(['statut' => 'rejetee', 'disponible' => false]);
    return redirect('/admin/dashboard')->with('success', 'Annonce rejetée !');
    });

    Route::delete('/admin/annonces/{id}', function($id) {
    \App\Models\Annonce::findOrFail($id)->delete();
    return redirect('/admin/dashboard')->with('success', 'Annonce supprimée !');
    });
    });

// ================================
// ADMIN + AGENT
// ================================
Route::middleware(['role:admin,agent'])->group(function () {

    Route::get('/agent/dashboard', function () {
        $agentId = session('user_id');
        $biens = \App\Models\Bien::where('id_agent', $agentId)
                    ->orderBy('idBiens', 'desc')->get();
        $rendezvous = \App\Models\RendezVous::where('id_agent', $agentId)
                    ->orderBy('dateRdv', 'desc')->get();
        $totalBiens = $biens->count();
        $totalRdv = $rendezvous->count();
        $rdvConfirmes = $rendezvous->where('statut', 'confirme')->count();
        return view('dashboard.agent', compact(
            'biens', 'rendezvous', 'totalBiens',
            'totalRdv', 'rdvConfirmes'
        ));
    });

    // ✅ Nos Biens — admin + agent seulement
    Route::get('/nos-biens', function () {
        $query = \App\Models\Bien::whereHas('annonce', function($q) {
        $q->where('statut', 'publiee');
        });

        if (request('categorie')) {
            $query->where('categorie', request('categorie'));
        }
        if (request('prix_min')) {
            $query->where('prix', '>=', request('prix_min'));
        }
        if (request('prix_max')) {
            $query->where('prix', '<=', request('prix_max'));
        }
        if (request('ville')) {
            $query->where('adresse', 'LIKE', '%' . request('ville') . '%');
        }

        $biens = $query->orderBy('idBiens', 'desc')->get();
        $totalBiens = \App\Models\Bien::whereHas('annonce', function($q) {
        $q->where('statut', 'publiee');
        })->count();

        return view('nos-biens', compact('biens', 'totalBiens'));
    });

    Route::prefix('biens')->group(function () {
        Route::get('/', [BienCnt::class, 'index']);
        Route::get('/create', [BienCnt::class, 'create']);
        Route::post('/', [BienCnt::class, 'store']);
        Route::get('/{id}/edit', [BienCnt::class, 'edit']);
        Route::put('/{id}', [BienCnt::class, 'update']);
        Route::delete('/{id}', [BienCnt::class, 'destroy']);
        Route::get('/{id}/images', [ImageCnt::class, 'create']);
        Route::post('/{id}/images', [ImageCnt::class, 'store']);
    });

    Route::prefix('admin/annonces')->group(function () {
        Route::get('/', [AnnonceCnt::class, 'index']);
        Route::get('/create', [AnnonceCnt::class, 'create']);
        Route::post('/', [AnnonceCnt::class, 'store']);
        Route::get('/{id}', [AnnonceCnt::class, 'show']);
        Route::get('/{id}/edit', [AnnonceCnt::class, 'edit']);
        Route::put('/{id}', [AnnonceCnt::class, 'update']);
        Route::delete('/{id}', [AnnonceCnt::class, 'destroy']);
    });

    Route::prefix('images')->group(function () {
        Route::post('/', [ImageCnt::class, 'store']);
        Route::delete('/{id}', [ImageCnt::class, 'destroy']);
    });
});

// ================================
// ADMIN + AGENT + RECEPTION
// ================================
Route::middleware(['role:admin,agent,reception'])->group(function () {

    Route::get('/reception/dashboard', function () {
        $tousRdv = \App\Models\RendezVous::orderBy('dateRdv', 'desc')->get();
        $rdvEnAttente = $tousRdv->where('statut', 'en_attente');
        $totalRdv = $tousRdv->count();
        $rdvAttente = $rdvEnAttente->count();
        $rdvConfirmes = $tousRdv->where('statut', 'confirme')->count();
        $rdvAnnules = $tousRdv->where('statut', 'annule')->count();
        return view('dashboard.reception', compact(
            'tousRdv', 'rdvEnAttente', 'totalRdv',
            'rdvAttente', 'rdvConfirmes', 'rdvAnnules'
        ));
    });

    Route::prefix('rendezvous')->group(function () {
        Route::get('/', [RendezVousCnt::class, 'index']);
        Route::get('/create', [RendezVousCnt::class, 'create']);
        Route::get('/{id}', [RendezVousCnt::class, 'show']);
        Route::get('/{id}/edit', [RendezVousCnt::class, 'edit']);
        Route::put('/{id}', [RendezVousCnt::class, 'update']);
        Route::delete('/{id}', [RendezVousCnt::class, 'destroy']);
    });
});

// ================================
// CLIENT + TOUS — Créer un RDV
// ================================
Route::middleware(['role:client,admin,agent,reception'])->group(function () {
    Route::post('/rendezvous', [RendezVousCnt::class, 'store']);
});

// ================================
// CLIENT SEULEMENT
// ================================
Route::middleware(['role:client'])->group(function () {
    Route::get('/client/dashboard', function () {
        $user = \App\Models\Utilisateur::find(session('user_id'));
        $rendezvous = \App\Models\RendezVous::where('id_client', session('user_id'))
                        ->orderBy('dateRdv', 'desc')
                        ->get();
        $totalRdv = $rendezvous->count();
        $rdvConfirmes = $rendezvous->where('statut', 'confirme')->count();
        $rdvEnAttente = $rendezvous->where('statut', 'en_attente')->count();
        return view('dashboard.client', compact(
            'user', 'rendezvous', 'totalRdv',
            'rdvConfirmes', 'rdvEnAttente'
        ));
    });
});

// ================================
// ROUTE PUBLIQUE — Détail d'un bien
// ⚠️ Doit être TOUT EN BAS
// ================================
Route::get('/biens/{id}', [BienCnt::class, 'show']);
Route::post('/chatbot', [ChatbotController::class, 'ask']);
Route::get('/chatbot', function () {
    return view('chatbot');
});
