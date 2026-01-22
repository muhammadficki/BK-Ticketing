<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeTiket extends Model
{

    protected $table = 'tipe_tickets';

    protected $fillable = ['nama'];
}
