<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GENRE.
 */
class Genre extends Model
{
    protected $table = 'genre';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_genr',
        'intitule_gen',
        'prix_jour',
        'abbrev_genre',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code_genr' => 'integer',
            'prix_jour' => 'decimal:4',
        ];
    }
}
