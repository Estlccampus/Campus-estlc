<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Paiement
 * 
 * @property int $PAIEMENT_ID
 * @property string $ETUDIANT_ID
 * @property int $MONTANT
 * @property string $REFERENCE
 * @property string $OPERATEUR
 * @property string $STATUT
 * @property Carbon $DATE_PAIEMENT
 * @property string $RECU_PDF
 * 
 * @property Etudiant $etudiant
 *
 * @package App\Models
 */
class Paiement extends Model
{
	protected $table = 'paiements';
	protected $primaryKey = 'PAIEMENT_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'PAIEMENT_ID' => 'int',
		'MONTANT' => 'int',
		'DATE_PAIEMENT' => 'datetime'
	];

	protected $fillable = [
		'ETUDIANT_ID',
		'MONTANT',
		'REFERENCE',
		'OPERATEUR',
		'STATUT',
		'DATE_PAIEMENT',
		'RECU_PDF'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class, 'ETUDIANT_ID');
	}
}
