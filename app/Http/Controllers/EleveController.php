<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Eleve, Classe};
use \App\Http\Requests\EleveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

use Barryvdh\DomPDF\Facade\pdf;
use Illuminate\Support\Facades\DB;


class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(?Classe $classe = null): View
    {
        $query = $classe ? $classe->eleves() : Eleve::query();
        $eleves = $query->paginate(10);
        $classes = Classe::all();
        $libelle = $classe?->libelle;
        return view('index', compact('eleves', 'classes', 'libelle'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::all();
        return view('create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EleveRequest $request) :RedirectResponse
    {
        // Récupération des données validées
        $data = $request->validated();
        // Enregistrement de la photographie, si elle existe
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('photos', 'public');
        }
        // Insertion de l’élève dans la base de données
        Eleve::create($data);
        // Retour Sà la liste avec un message de confirmation
        return redirect()
            ->route('eleves.index')
            ->with('info', "L'élève a bien été créé");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
         $eleve = Eleve::findOrFail($id);
         return view ("show", compact('eleve')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $eleve = Eleve::findOrFail($id);
        return view('edit', compact('eleve'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EleveRequest $request, int $id)
    {
        // Récupération de l'élève à modifier
        $eleve = Eleve::findOrFail($id);
        // Données validées, sans le fichier image
        $data = $request->safe()->except('image');
        // Une nouvelle photo a-t-elle été choisie ?
        $ancienneImage = $eleve->image;
        if ($request->hasFile('image')) 
        {
            $data['image'] = $request->file('image')
            ->store('photos', 'public');
        }
        // Mise à jour des informations en base
        $eleve->update($data);
        // Suppression de l’ancienne photo après remplacemenif ($request->hasFile('image') && $ancienneImage) 
        {
            Storage::disk('public')->delete($ancienneImage);
        }
        return redirect()->route('eleves.index')
        ->with('info', "L’élève a bien été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    // Supprimer un élève
    public function destroy(int $id)
    {
        $eleve = Eleve::findOrFail($id);
        $eleve->delete() ;
        return back()->with('info', "l'élève a été supprimé");
    }
    
    public function creerPDF(?Classe $classe = null)
    {
        $query = DB::table('eleves')
        ->join('classes', 'eleves.classe_id', '=', 'classes.id')
        ->select('eleves.*', 'classes.libelle');
        
        if ($classe) {
            $query->where('eleves.classe_id', $classe->id);
        }
        $eleves = $query->orderBy('eleves.nom')->get();
        $data = [
            'titre' => $classe ? 'Liste des élèves - ' . $classe->libelle
            : 'Liste des élèves',
        'date' => now()->format('d/m/Y'),
        'eleves' => $eleves
        ];
        $pdf = Pdf::loadView('pdf', $data) ->setPaper('a4', 'landscape');
        //setPaper() permet de modifier le format du papier et son orientation
        //return $pdf->download('eleves.pdf');
        return $pdf->stream('eleves.pdf'); 
        /* le fichier s'ouvre directement dans le navigateur, ensuite on peut le visualiser et
        télécharger le fichier */
    }
}
    

