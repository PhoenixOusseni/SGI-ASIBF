<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITS_MARCHE.
 */
class ProduitsMarche extends Model
{
    protected $table = 'produits_marche';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'qute_imp',
        'ref_mar',
        'code_xts',
        'groupecolis',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_imp' => 'decimal:3',
        ];
    }
}
