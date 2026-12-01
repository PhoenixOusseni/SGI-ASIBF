<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TYPE_ABSENCES.
 */
class TypeAbsences extends Model
{
    protected $table = 'type_absences';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_type',
        'lib_type',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_type' => 'decimal:4',
        ];
    }
}
