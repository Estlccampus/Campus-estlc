<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Personnel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ComptePersonnel extends Controller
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
        $validated=$request->validate([
            'DIVISION_ID'=>['nullable','exists:divisions,DIVISION_ID'],
            'DEPARTEMENT_ID'=>['nullable','exists:departement,DEPARTEMENT_ID'],
            'MATRICULE_PERSO'=>['required','unique:personnels,MATRICULE_PERSO'],
            'NOM'=>['required','max:100'],
            'PRENOM'=>['required','max:100'],
            'SEXE'=>['required',Rule::in(['M','F'])],
            'DATE_NAIS'=>['required','date'],
            'EMAIL' => ['required', 'email', 'max:255', 'unique:personnels,EMAIL'],
            'TELEPHONE'=>['nullable','integer'],
            'ADRESSE'=>['required','max:200'],
            'SPECIALITE'=>['required','max:100'],
            'FONCTION'=>['required','max:100'],
            'TYPE_PERSO'=>['required',Rule::in(['ENSEIGNANT','NON ENSEIGNANT'])],
            'password'=>['required','string','min:6']
        ]);

        $personnel = Personnel::create([
            'PERSO_ID' => Str::uuid()->toString(),
            'DIVISION_ID' => $validated['DIVISION_ID'] ?? null,
            'DEPARTEMENT_ID' => $validated['DEPARTEMENT_ID'] ?? null,
            'MATRICULE_PERSO' => $validated['MATRICULE_PERSO'],
            'NOM' => $validated['NOM'],
            'PRENOM' => $validated['PRENOM'],
            'SEXE' => $validated['SEXE'],
            'DATE_NAIS' => $validated['DATE_NAIS'],
            'EMAIL' => $validated['EMAIL'],
            'TELEPHONE' => $validated['TELEPHONE'] ?? null,
            'ADRESSE' => $validated['ADRESSE'],
            'SPECIALITE' => $validated['SPECIALITE'],
            'FONCTION' => $validated['FONCTION'],
            'TYPE_PERSO' => $validated['TYPE_PERSO'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'Personnel créé avec succès',
            'personnel' => $personnel
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $matricule=$request->MATRICULE_PERSO;
        $password=$request->password;

        $personnel=Personnel::where('MATRICULE_PERSO',$matricule)->first();

        if(!Hash::check($request->password,$personnel->password)){
            return response()->json([
                'message'=>'Mot de passe incorrect',
                401
            ]);
        }

        return response()->json([
            'message'=>'Personnel Repertorié',
            'data'=>$personnel,
            201
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated=$request->validate([
            'DIVISION_ID'=>['sometimes','nullable','exists:divisions,DIVISION_ID'],
            'DEPARTEMENT_ID'=>['sometimes','nullable','exists:departement,DEPARTEMENT_ID'],
            'MATRICULE_PERSO'=>['required','exists:personnels,MATRICULE_PERSO'],
            'NOM'=>['sometimes','required','max:100'],
            'PRENOM'=>['sometimes','required','max:100'],
            'SEXE'=>['sometimes','required',Rule::in(['M','F'])],
            'DATE_NAIS'=>['sometimes','required','date'],
            'EMAIL' => ['sometimes','required', 'email', 'max:255', 'unique:personnels,EMAIL'],
            'TELEPHONE'=>['sometimes','nullable','integer'],
            'ADRESSE'=>['sometimes','required','max:200'],
            'SPECIALITE'=>['sometimes','required','max:100'],
            'FONCTION'=>['sometimes','required','max:100'],
            'TYPE_PERSO'=>['sometimes','required',Rule::in(['ENSEIGNANT','NON ENSEIGNANT'])],
            'password'=>['sometimes','required','string','min:6']
        ]);

        $personnel=Personnel::where('MATRICULE_PERSO',$validated['MATRICULE_PERSO'])->firstOrFail();
        unset($validated['MATRICULE_PERSO']);
        $personnel->fill($validated);
       //password=$validated['password'];
        if(!empty($validated['password'])){
            $personnel->password=Hash::make($password);
        }
        $personnel->save();

        return response()->json([
            'message'=>'Personnel modifié avec succès',
            'data'=>$personnel,
            201
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $validated=$request->validate([
            'MATRICULE_PERSO'=>['required','exists:personnels,MATRICULE_PERSO']
        ]);

        $personnel=Personnel::where('MATRICULE_PERSO',$validated['MATRICULE_PERSO'])->firstOrFail();
        $personnel->delete();

        return response()->json([
            'message'=>'Personnel supprimé avec succès'
        ]);
    }
}
