<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Filiere
 * 
 * @property int $FILIERE_ID
 * @property int $DEPARTEMENT_ID
 * @property string $NOM
 * @property string $CODE
 * 
 * @property Departement $departement
 * @property Collection|Niveau[] $niveaux
 *
 * @package App\Models
 */
class Filiere extends Model
{
	protected $table = 'filieres';
	protected $primaryKey = 'FILIERE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'FILIERE_ID' => 'int',
		'DEPARTEMENT_ID' => 'int'
	];

	protected $fillable = [
		'DEPARTEMENT_ID',
		'NOM',
		'CODE'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class, 'DEPARTEMENT_ID');
	}

	public function niveaux()
	{
		return $this->hasMany(Niveau::class, 'FILIERE_ID');
	}
}
