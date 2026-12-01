<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMMANDS_XTS.
 */
class CommandsXts extends Model
{
    protected $table = 'commands_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_cmd',
        'code_xts',
        'units_xts',
        'pu_xts',
        'qute_xts',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_cmd' => 'decimal:4',
            'pu_xts' => 'decimal:4',
            'qute_xts' => 'decimal:4',
        ];
    }
}
