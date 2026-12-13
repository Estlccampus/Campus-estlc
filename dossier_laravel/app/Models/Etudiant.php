<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etudiant
 * 
 * @property string $ETUDIANT_ID
 * @property int $NIVEAU_ID
 * @property string $MATRICULE
 * @property string $NOM
 * @property string $PRENOM
 * @property string $SEXE
 * @property Carbon $DATE_NAIS
 * @property string $LIEU_NAIS
 * @property string $NATIONALITE
 * @property string $EMAIL
 * @property int|null $TELEPHONE
 * @property string $ADRESSE
 * @property string $password
 * 
 * @property Niveau $niveau
 * @property Collection|Note[] $notes
 * @property Collection|Paiement[] $paiements
 * @property Collection|Presence[] $presences
 *
 * @package App\Models
 */
class Etudiant extends Model
{
	protected $table = 'etudiant';
	protected $primaryKey = 'ETUDIANT_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'NIVEAU_ID' => 'int',
		'DATE_NAIS' => 'datetime',
		'TELEPHONE' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'NIVEAU_ID',
		'MATRICULE',
		'NOM',
		'PRENOM',
		'SEXE',
		'DATE_NAIS',
		'LIEU_NAIS',
		'NATIONALITE',
		'EMAIL',
		'TELEPHONE',
		'ADRESSE',
		'password'
	];

	public function niveau()
	{
		return $this->belongsTo(Niveau::class, 'NIVEAU_ID');
	}

	public function notes()
	{
		return $this->hasMany(Note::class, 'ETUDIANT_ID');
	}

	public function paiements()
	{
		return $this->hasMany(Paiement::class, 'ETUDIANT_ID');
	}

	public function presences()
	{
		return $this->hasMany(Presence::class, 'ETUDIANT_ID');
	}
}
