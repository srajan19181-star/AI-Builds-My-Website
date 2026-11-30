<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Business extends Model {protected $guarded=['id'];protected $casts=['links'=>'array','research'=>'array','facts'=>'array','approved'=>'array'];public function sources(){return $this->hasMany(Source::class);}public function website(){return $this->hasOne(Website::class);} }
