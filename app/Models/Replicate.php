<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Replicate extends Model
{
    use HasFactory;

    protected $table = 'tbl_repliacte_store';
    protected $guarded = [];
    public $timestamps = false; 
}
