<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Website extends Model {protected $guarded=['id'];protected $casts=['draft'=>'array','published'=>'array','published_at'=>'datetime'];public function business(){return $this->belongsTo(Business::class);}public function enquiries(){return $this->hasMany(Enquiry::class);}public function versions(){return $this->hasMany(WebsiteVersion::class);} }
