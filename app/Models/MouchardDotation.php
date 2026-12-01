<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOUCHARD_DOTATION.
 */
class MouchardDotation extends Model
{
    protected $table = 'mouchard_dotation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdotation',
        'user_enreg_dot',
        'date_enreg_dot',
        'user_valid_dot',
        'date_valid_dot',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_enreg_dot' => 'datetime',
            'date_valid_dot' => 'datetime',
        ];
    }
}
