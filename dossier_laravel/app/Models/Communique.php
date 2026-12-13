<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Communique
 * 
 * @property int $COMMUNIQUE_ID
 * @property string $PERSO_ID
 * @property string $TITRE
 * @property string $CONTENU
 * @property string $CIBLE
 * @property Carbon $DATE_PUBLICATION
 * 
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class Communique extends Model
{
	protected $table = 'communiques';
	protected $primaryKey = 'COMMUNIQUE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'COMMUNIQUE_ID' => 'int',
		'DATE_PUBLICATION' => 'datetime'
	];

	protected $fillable = [
		'PERSO_ID',
		'TITRE',
		'CONTENU',
		'CIBLE',
		'DATE_PUBLICATION'
	];

	public function personnel()
	{
		return $this->belongsTo(Personnel::class, 'PERSO_ID');
	}
}
