<?php

namespace App\Models;

use Database\Factories\TagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasFactory;

    protected $fillable = ['nombre'];

    /**
     * @return BelongsToMany<Transaccion, $this>
     */
    public function transacciones(): BelongsToMany
    {
        return $this->belongsToMany(Transaccion::class, 'tag_transaccion');
    }
}
