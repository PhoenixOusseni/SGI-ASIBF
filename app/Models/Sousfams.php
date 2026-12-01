<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SOUSFAMS.
 */
class Sousfams extends Model
{
    protected $table = 'sousfams';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_sfam',
        'code_fam',
        'lib_sfam',
        'qute_sfam',
        'stock_mini',
        'f_famille',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_sfam' => 'decimal:4',
            'stock_mini' => 'decimal:4',
        ];
    }
}
