<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Division
 * 
 * @property int $DIVISION_ID
 * @property string $NOM
 * @property string $CODE
 * 
 * @property Collection|Personnel[] $personnels
 *
 * @package App\Models
 */
class Division extends Model
{
	protected $table = 'divisions';
	protected $primaryKey = 'DIVISION_ID';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'DIVISION_ID' => 'int'
	];

	protected $fillable = [
		'NOM',
		'CODE'
	];

	public function personnels()
	{
		return $this->hasMany(Personnel::class, 'DIVISION_ID');
	}
}
