<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Classe, Prof};

use Barryvdh\DomPDF\Facade\pdf;
use Illuminate\Support\Facades\DB;

class ProfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profs = Prof::with('classes')->orderBy('nom')->paginate(3);

        return view('professeur', compact('profs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $profs = Prof::findOrFail($id);
        $profs->delete() ;
        return back()->with('info', "Le professeur a été supprimé avec succès !");
    }
    
    public function CreerPDF()
    {
        $profs = DB::table('profs')
        ->select('profs.*')
        ->orderBy('profs.nom')
        ->get();

        $data = [
            'titre' => 'Liste des professeurs',
            'date' => now()->format('d/m/Y'),
            'profs' => $profs,
            // le nombre total de prof
            'total' => $profs->count()
            ];
            
            $pdf = Pdf::loadView('profCreerPDF', $data);
            //->setPaper('a4', 'landscape');
            
            return $pdf->stream('profs.pdf');
     }
}
