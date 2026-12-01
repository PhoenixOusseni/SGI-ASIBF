<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AGT_HABILITATION.
 */
class AgtHabilitation extends Model
{
    protected $table = 'agt_habilitation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_hbt',
        'code',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code' => 'integer',
        ];
    }
}
