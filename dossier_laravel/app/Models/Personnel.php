<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Personnel
 * 
 * @property string $PERSO_ID
 * @property int|null $DIVISION_ID
 * @property int|null $DEPARTEMENT_ID
 * @property string $MATRICULE_PERSO
 * @property string $NOM
 * @property string|null $PRENOM
 * @property string $SEXE
 * @property Carbon $DATE_NAIS
 * @property string $EMAIL
 * @property int $TELEPHONE
 * @property string $ADRESSE
 * @property string $SPECIALITE
 * @property string $FONCTION
 * @property string $TYPE_PERSO
 * @property string $password
 * 
 * @property Departement|null $departement
 * @property Division|null $division
 * @property Collection|Communique[] $communiques
 * @property Collection|EmploiDeTemp[] $emploi_de_temps
 * @property Collection|Ressource[] $ressources
 *
 * @package App\Models
 */
class Personnel extends Model
{
	protected $table = 'personnels';
	protected $primaryKey = 'PERSO_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'DIVISION_ID' => 'int',
		'DEPARTEMENT_ID' => 'int',
		'DATE_NAIS' => 'datetime',
		'TELEPHONE' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'PERSO_ID',
		'DIVISION_ID',
		'DEPARTEMENT_ID',
		'MATRICULE_PERSO',
		'NOM',
		'PRENOM',
		'SEXE',
		'DATE_NAIS',
		'EMAIL',
		'TELEPHONE',
		'ADRESSE',
		'SPECIALITE',
		'FONCTION',
		'TYPE_PERSO',
		'password'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class, 'DEPARTEMENT_ID');
	}

	public function division()
	{
		return $this->belongsTo(Division::class, 'DIVISION_ID');
	}

	public function communiques()
	{
		return $this->hasMany(Communique::class, 'PERSO_ID');
	}

	public function emploi_de_temps()
	{
		return $this->hasMany(EmploiDeTemp::class, 'PERSO_ID');
	}

	public function ressources()
	{
		return $this->hasMany(Ressource::class, 'PERSO_ID');
	}
}
