<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Niveau
 * 
 * @property int $NIVEAU_ID
 * @property int $FILIERE_ID
 * @property string $CODE
 * 
 * @property Filiere $filiere
 * @property Collection|EmploiDeTemp[] $emploi_de_temps
 * @property Collection|Etudiant[] $etudiants
 * @property Collection|UE[] $u_e_s
 *
 * @package App\Models
 */
class Niveau extends Model
{
	protected $table = 'niveaux';
	protected $primaryKey = 'NIVEAU_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'NIVEAU_ID' => 'int',
		'FILIERE_ID' => 'int'
	];

	protected $fillable = [
		'FILIERE_ID',
		'CODE'
	];

	public function filiere()
	{
		return $this->belongsTo(Filiere::class, 'FILIERE_ID');
	}

	public function emploi_de_temps()
	{
		return $this->hasMany(EmploiDeTemp::class, 'NIVEAU_ID');
	}

	public function etudiants()
	{
		return $this->hasMany(Etudiant::class, 'NIVEAU_ID');
	}

	public function u_e_s()
	{
		return $this->hasMany(UE::class, 'NIVEAU_ID');
	}
}
