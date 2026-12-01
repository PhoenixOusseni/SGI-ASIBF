<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.BESOINS.
 */
class Besoins extends Model
{
    protected $table = 'besoins';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_bes',
        'date_bes',
        'num_fact',
        'marketeur',
        'affect_bes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_bes' => 'integer',
            'date_bes' => 'datetime',
        ];
    }
}
