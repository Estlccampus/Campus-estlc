<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Requete
 * 
 * @property int $REQUETE_ID
 * @property int|null $EC_ID
 * @property string $TYPE
 * @property string $DESCRIPTION
 * @property string $STATUT
 * @property string|null $REPONSE
 * @property Carbon $DATE_SOUMISSION
 * 
 * @property EC|null $e_c
 *
 * @package App\Models
 */
class Requete extends Model
{
	protected $table = 'requetes';
	protected $primaryKey = 'REQUETE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'REQUETE_ID' => 'int',
		'EC_ID' => 'int',
		'DATE_SOUMISSION' => 'datetime'
	];

	protected $fillable = [
		'EC_ID',
		'TYPE',
		'DESCRIPTION',
		'STATUT',
		'REPONSE',
		'DATE_SOUMISSION'
	];

	public function e_c()
	{
		return $this->belongsTo(EC::class, 'EC_ID');
	}
}
