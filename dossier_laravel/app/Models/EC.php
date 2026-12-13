<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EC
 * 
 * @property int $EC_ID
 * @property int $UE_ID
 * @property string $CODE
 * @property string $NOM
 * @property int $CREDIT
 * 
 * @property UE $u_e
 * @property Collection|EmploiDeTemp[] $emploi_de_temps
 * @property Collection|Note[] $notes
 * @property Collection|Requete[] $requetes
 * @property Collection|Ressource[] $ressources
 * @property Collection|Session[] $sessions
 *
 * @package App\Models
 */
class EC extends Model
{
	protected $table = 'e_c_s';
	protected $primaryKey = 'EC_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'EC_ID' => 'int',
		'UE_ID' => 'int',
		'CREDIT' => 'int'
	];

	protected $fillable = [
		'UE_ID',
		'CODE',
		'NOM',
		'CREDIT'
	];

	public function u_e()
	{
		return $this->belongsTo(UE::class, 'UE_ID');
	}

	public function emploi_de_temps()
	{
		return $this->hasMany(EmploiDeTemp::class, 'EC_ID');
	}

	public function notes()
	{
		return $this->hasMany(Note::class, 'EC_ID');
	}

	public function requetes()
	{
		return $this->hasMany(Requete::class, 'EC_ID');
	}

	public function ressources()
	{
		return $this->hasMany(Ressource::class, 'EC_ID');
	}

	public function sessions()
	{
		return $this->hasMany(Session::class, 'EC_ID');
	}
}
