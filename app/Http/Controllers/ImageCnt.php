<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use App\Models\Bien;

class ImageCnt extends Controller
{
    public function create($id)
    {
        $bien = Bien::findOrFail($id);
        $images = Image::where('id_biens', $id)->get();
        return view('dashboard.image-upload', compact('bien', 'images'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        $bien = Bien::findOrFail($id);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $nomFichier = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/biens'), $nomFichier);

                Image::create([
                    'nom_fichier' => $nomFichier,
                    'chemin'      => 'uploads/biens/' . $nomFichier,
                    'id_biens'    => $id,
                ]);
            }
        }

        return redirect('/admin/dashboard')
            ->with('success', 'Images ajoutées avec succès !');
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);
        // Supprimer le fichier
        if (file_exists(public_path($image->chemin))) {
            unlink(public_path($image->chemin));
        }
        $image->delete();
        return redirect()->back()->with('success', 'Image supprimée !');
    }
}