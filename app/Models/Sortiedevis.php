<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIEDEVIS.
 */
class Sortiedevis extends Model
{
    protected $table = 'sortiedevis';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_sort',
        'lib_produit',
        'codeproduit',
        'datedevis',
        'frais',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sort' => 'integer',
            'datedevis' => 'datetime',
            'frais' => 'decimal:3',
        ];
    }
}
