<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class token extends Model
{
    use HasFactory;
    protected $fillable = ['token','user_id','expired_at','used'];
    
    public $timestamps = true;
}
