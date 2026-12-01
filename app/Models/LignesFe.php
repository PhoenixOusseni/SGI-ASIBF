<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.LIGNES_FE.
 */
class LignesFe extends Model
{
    protected $table = 'lignes_fe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_ligne',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_ligne' => 'decimal:4',
        ];
    }
}
