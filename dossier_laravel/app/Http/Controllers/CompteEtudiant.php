<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Etudiant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class CompteEtudiant extends Controller
{
    /**
     * Display a listing of the resource.
    */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated=$request->validate([
            'NIVEAU_ID' => ['required', 'exists:niveaux,NIVEAU_ID'],
            'MATRICULE' => ['required', 'string', 'max:20', 'unique:etudiant,MATRICULE'],
            'NOM' => ['required', 'string', 'max:100'],
            'PRENOM' => ['required', 'string', 'max:100'],
            'SEXE' => ['required', Rule::in(['M', 'F'])],
            'DATE_NAIS' => ['required', 'date'],
            'LIEU_NAIS' => ['required', 'string', 'max:100'],
            'NATIONALITE' => ['required', 'string', 'max:32'],
            'EMAIL' => ['required', 'email', 'max:255', 'unique:etudiant,EMAIL'],
            'TELEPHONE' => ['nullable', 'integer'],
            'ADRESSE' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $etudiant = Etudiant::create([
            'ETUDIANT_ID' => Str::uuid()->toString(),
            'NIVEAU_ID' => $validated['NIVEAU_ID'],
            'MATRICULE' => $validated['MATRICULE'],
            'NOM' => $validated['NOM'],
            'PRENOM' => $validated['PRENOM'],
            'SEXE' => $validated['SEXE'],
            'DATE_NAIS' => $validated['DATE_NAIS'],
            'LIEU_NAIS' => $validated['LIEU_NAIS'],
            'NATIONALITE' => $validated['NATIONALITE'],
            'EMAIL' => $validated['EMAIL'],
            'TELEPHONE' => $validated['TELEPHONE'] ?? null,
            'ADRESSE' => $validated['ADRESSE'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'Étudiant créé avec succès',
            'data' => $etudiant,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        /*$validated=$request->validate([
            'MATRICULE' => ['required', 'string', 'max:20', 'exists:etudiant,MATRICULE'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        $etudiant=Etudiant::where('MATRICULE',$validated['MATRICULE'])->where('password',$validated('password'))->firstOrFail();
        */

        $matricule=$request->MATRICULE;
        $password=$request->password;

        $etudiant=Etudiant::where('matricule',$matricule)->first();
        if(!Hash::check($request->password, $etudiant->password)){
            return response()->json(['message'=>'Mot de passe incorrect'],401);
        }
        return response()->json([
            'message' => 'Étudiant repertorié',
            'data'=> $etudiant
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated=$request->validate([
            'NIVEAU_ID' => ['sometimes','required', 'exists:niveaux,NIVEAU_ID'],
            'MATRICULE' => ['required', 'string', 'max:20', 'exists:etudiant,MATRICULE'],
            'NOM' => ['sometimes','required', 'string', 'max:100'],
            'PRENOM' => ['sometimes','required', 'string', 'max:100'],
            'SEXE' => ['sometimes','required', Rule::in(['M', 'F'])],
            'DATE_NAIS' => ['sometimes','required', 'date'],
            'LIEU_NAIS' => ['sometimes','required', 'string', 'max:100'],
            'NATIONALITE' => ['sometimes','required', 'string', 'max:32'],
            'EMAIL' => ['sometimes','required', 'email', 'max:255', 'unique:etudiant,EMAIL'],
            'TELEPHONE' => ['sometimes','nullable', 'integer'],
            'ADRESSE' => ['sometimes','required', 'string', 'max:255'],
            'password' =>['sometimes','required', 'string', 'min:6'],
        ]);
        //'password' => Hash::make($validated['password']),
        $etudiant=Etudiant::where('MATRICULE',$validated['MATRICULE'])->firstOrFail();
        unset($validated['MATRICULE']);
        $etudiant->fill($validated);
        if(!empty($validated['password'])){
            $etudiant->password=Hash::make($password);
        }
        $etudiant->save();

        return response()->json([
            'message' => 'Étudiant Modifié avec succès',
            'data' => $etudiant,
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $validated=$request->validate([
            'MATRICULE' => ['required', 'string', 'max:20', 'exists:etudiant,MATRICULE']
        ]);

        $etudiant=Etudiant::where('MATRICULE',$validated['MATRICULE'])->firstOrFail();
        $etudiant->delete();

        return response()->json([
            'message'=>'etudiant supprimé avec succès'
        ]);
    }
}
