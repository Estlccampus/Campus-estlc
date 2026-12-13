<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Ressource
 * 
 * @property int $RESSOURCE_ID
 * @property int|null $EC_ID
 * @property string $PERSO_ID
 * @property string $TITRE
 * @property string $CHEMIN_FICHIER
 * @property Carbon $DATE_DEPOT
 * 
 * @property EC|null $e_c
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class Ressource extends Model
{
	protected $table = 'ressources';
	protected $primaryKey = 'RESSOURCE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'RESSOURCE_ID' => 'int',
		'EC_ID' => 'int',
		'DATE_DEPOT' => 'datetime'
	];

	protected $fillable = [
		'EC_ID',
		'PERSO_ID',
		'TITRE',
		'CHEMIN_FICHIER',
		'DATE_DEPOT'
	];

	public function e_c()
	{
		return $this->belongsTo(EC::class, 'EC_ID');
	}

	public function personnel()
	{
		return $this->belongsTo(Personnel::class, 'PERSO_ID');
	}
}
