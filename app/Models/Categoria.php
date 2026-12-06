<?php

namespace App\Models;

use Database\Factories\CategoriaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    /** @use HasFactory<CategoriaFactory> */
    use HasFactory;
    use SoftDeletes;

    /**
     * @return HasMany<Transaccion, $this>
     */
    protected $fillable = ['nombre', 'descripcion'];
    /**
     * @return HasMany<Transaccion, $this>
     */
    public function transacciones(): HasMany
    {
        return $this->hasMany(Transaccion::class, 'categoria_id');
    }
}
