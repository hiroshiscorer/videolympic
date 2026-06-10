<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Atleta extends Model
{
    use HasFactory;

    public function Pais(): BelongsTo
    {
        return $this->BelongsTo(Pais::class, 'pais_id');
    }

}
