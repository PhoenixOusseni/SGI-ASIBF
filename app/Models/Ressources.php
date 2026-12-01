<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RESSOURCES.
 */
class Ressources extends Model
{
    protected $table = 'ressources';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_res',
        'nom_res',
        'type_res',
        'genre_res',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_res' => 'integer',
        ];
    }
}
