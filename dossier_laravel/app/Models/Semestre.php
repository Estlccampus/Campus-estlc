<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Semestre
 * 
 * @property int $SEMESTRE_ID
 * @property int $NUMERO
 * 
 * @property Collection|EmploiDeTemp[] $emploi_de_temps
 * @property Collection|UE[] $u_e_s
 *
 * @package App\Models
 */
class Semestre extends Model
{
	protected $table = 'semestres';
	protected $primaryKey = 'SEMESTRE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'SEMESTRE_ID' => 'int',
		'NUMERO' => 'int'
	];

	protected $fillable = [
		'NUMERO'
	];

	public function emploi_de_temps()
	{
		return $this->hasMany(EmploiDeTemp::class, 'SEMESTRE_ID_CONCERNE3');
	}

	public function u_e_s()
	{
		return $this->hasMany(UE::class, 'SEMESTRE_ID');
	}
}
