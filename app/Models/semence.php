<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactories;

class Semence extends Model
{
    protected $fillable = ['nom', 'type', 'description', 'quantite', 'date_achat'];

}


