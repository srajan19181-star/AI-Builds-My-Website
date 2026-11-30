<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WebsiteVersion extends Model {protected $guarded=['id'];protected $casts=['snapshot'=>'array'];}
