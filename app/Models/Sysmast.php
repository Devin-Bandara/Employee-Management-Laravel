<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sysmast extends Model
{
    use HasFactory;
    protected $table = 'sysmast';      
    protected $primaryKey = 'SYSSNO';
    public $incrementing = true;
    protected $keyType = 'int'; 
    public $timestamps = false;       

    protected $fillable = ['SYSRTP', 'SYSRNO', 'SYSDES'];
}
