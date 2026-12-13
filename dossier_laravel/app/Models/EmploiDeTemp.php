<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EmploiDeTemp
 * 
 * @property int $SEMESTRE_ID
 * @property int $NIVEAU_ID
 * @property int $SEMESTRE_ID_CONCERNE3
 * @property int $EC_ID
 * @property string $PERSO_ID
 * @property int $NUMERO
 * @property string $NOM
 * 
 * @property EC $e_c
 * @property Niveau $niveau
 * @property Personnel $personnel
 * @property Semestre $semestre
 *
 * @package App\Models
 */
class EmploiDeTemp extends Model
{
	protected $table = 'emploi_de_temps';
	protected $primaryKey = 'SEMESTRE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'SEMESTRE_ID' => 'int',
		'NIVEAU_ID' => 'int',
		'SEMESTRE_ID_CONCERNE3' => 'int',
		'EC_ID' => 'int',
		'NUMERO' => 'int'
	];

	protected $fillable = [
		'NIVEAU_ID',
		'SEMESTRE_ID_CONCERNE3',
		'EC_ID',
		'PERSO_ID',
		'NUMERO',
		'NOM'
	];

	public function e_c()
	{
		return $this->belongsTo(EC::class, 'EC_ID');
	}

	public function niveau()
	{
		return $this->belongsTo(Niveau::class, 'NIVEAU_ID');
	}

	public function personnel()
	{
		return $this->belongsTo(Personnel::class, 'PERSO_ID');
	}

	public function semestre()
	{
		return $this->belongsTo(Semestre::class, 'SEMESTRE_ID_CONCERNE3');
	}
}
