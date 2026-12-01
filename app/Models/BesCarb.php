<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.BES_CARB.
 */
class BesCarb extends Model
{
    protected $table = 'bes_carb';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lib_car',
        'qute_bes',
        'prix_bes',
        'num_bes',
        'etamaj',
        'etamaj1',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_bes' => 'integer',
            'prix_bes' => 'integer',
            'num_bes' => 'integer',
        ];
    }
}
