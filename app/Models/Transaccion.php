<?php

namespace App\Models;

use App\Models\Tag;
use Database\Factories\TransaccionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    /** @use HasFactory<TransaccionFactory> */
    use HasFactory;
}
