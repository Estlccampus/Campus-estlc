<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Note
 * 
 * @property int $NOTE_ID
 * @property int $EC_ID
 * @property string $ETUDIANT_ID
 * @property int|null $NOTE_CC
 * @property int|null $NOTE_EXAM
 * @property int|null $NOTE_TP
 * @property int|null $NOTE_STAGE
 * @property int|null $NOTE_FINALE
 * @property string $ANNEE_ACADEMIQUE
 * 
 * @property Etudiant $etudiant
 * @property EC $e_c
 *
 * @package App\Models
 */
class Note extends Model
{
	protected $table = 'notes';
	protected $primaryKey = 'NOTE_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'NOTE_ID' => 'int',
		'EC_ID' => 'int',
		'NOTE_CC' => 'int',
		'NOTE_EXAM' => 'int',
		'NOTE_TP' => 'int',
		'NOTE_STAGE' => 'int',
		'NOTE_FINALE' => 'int'
	];

	protected $fillable = [
		'EC_ID',
		'ETUDIANT_ID',
		'NOTE_CC',
		'NOTE_EXAM',
		'NOTE_TP',
		'NOTE_STAGE',
		'NOTE_FINALE',
		'ANNEE_ACADEMIQUE'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class, 'ETUDIANT_ID');
	}

	public function e_c()
	{
		return $this->belongsTo(EC::class, 'EC_ID');
	}
}
