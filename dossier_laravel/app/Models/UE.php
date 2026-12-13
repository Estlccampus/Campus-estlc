<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UE
 * 
 * @property int $UE_ID
 * @property int $SEMESTRE_ID
 * @property int $NIVEAU_ID
 * @property string $CODE
 * @property string $NOM
 * 
 * @property Niveau $niveau
 * @property Semestre $semestre
 * @property Collection|EC[] $e_c_s
 *
 * @package App\Models
 */
class UE extends Model
{
	protected $table = 'u_e_s';
	protected $primaryKey = 'UE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'UE_ID' => 'int',
		'SEMESTRE_ID' => 'int',
		'NIVEAU_ID' => 'int'
	];

	protected $fillable = [
		'SEMESTRE_ID',
		'NIVEAU_ID',
		'CODE',
		'NOM'
	];

	public function niveau()
	{
		return $this->belongsTo(Niveau::class, 'NIVEAU_ID');
	}

	public function semestre()
	{
		return $this->belongsTo(Semestre::class, 'SEMESTRE_ID');
	}

	public function e_c_s()
	{
		return $this->hasMany(EC::class, 'UE_ID');
	}
}
