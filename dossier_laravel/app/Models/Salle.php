<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Salle
 * 
 * @property int $SALLE_ID
 * @property string $NOM
 * @property string $CAMPUS
 * @property int $LATITUDE
 * @property int $LONGITUDE
 * @property int $CAPACITE
 * 
 * @property Collection|Session[] $sessions
 *
 * @package App\Models
 */
class Salle extends Model
{
	protected $table = 'salles';
	protected $primaryKey = 'SALLE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'SALLE_ID' => 'int',
		'LATITUDE' => 'int',
		'LONGITUDE' => 'int',
		'CAPACITE' => 'int'
	];

	protected $fillable = [
		'NOM',
		'CAMPUS',
		'LATITUDE',
		'LONGITUDE',
		'CAPACITE'
	];

	public function sessions()
	{
		return $this->hasMany(Session::class, 'SALLE_ID');
	}
}
