<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Departement
 * 
 * @property int $DEPARTEMENT_ID
 * @property string $NOM
 * 
 * @property Collection|Filiere[] $filieres
 * @property Collection|Personnel[] $personnels
 *
 * @package App\Models
 */
class Departement extends Model
{
	protected $table = 'departement';
	protected $primaryKey = 'DEPARTEMENT_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'DEPARTEMENT_ID' => 'int'
	];

	protected $fillable = [
		'NOM'
	];

	public function filieres()
	{
		return $this->hasMany(Filiere::class, 'DEPARTEMENT_ID');
	}

	public function personnels()
	{
		return $this->hasMany(Personnel::class, 'DEPARTEMENT_ID');
	}
}
