<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empmast extends Model
{
    use HasFactory;

    protected $table = 'empmast';
    protected $primaryKey = 'EMPSNO';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
    protected $with = ['department'];

    protected $fillable = [
        'EMPEMP', 'EMPNAM', 'EMPBAL', 'EMPDEPSNO', 
        'EMPDOB', 'EMPMOF', 'EMPACTYN'
    ];

    public function department()
    {
        return $this->belongsTo(Sysmast::class, 'EMPDEPSNO', 'SYSSNO');
    }
}
