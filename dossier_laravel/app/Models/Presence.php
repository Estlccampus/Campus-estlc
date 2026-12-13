<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Presence
 * 
 * @property int $PRESENCE_ID
 * @property int $SESSION_ID
 * @property string $ETUDIANT_ID
 * @property string $STATUT
 * @property Carbon $DATE_SCAN
 * 
 * @property Etudiant $etudiant
 * @property Session $session
 *
 * @package App\Models
 */
class Presence extends Model
{
	protected $table = 'presence';
	protected $primaryKey = 'PRESENCE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'PRESENCE_ID' => 'int',
		'SESSION_ID' => 'int',
		'DATE_SCAN' => 'datetime'
	];

	protected $fillable = [
		'SESSION_ID',
		'ETUDIANT_ID',
		'STATUT',
		'DATE_SCAN'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class, 'ETUDIANT_ID');
	}

	public function session()
	{
		return $this->belongsTo(Session::class, 'SESSION_ID');
	}
}
