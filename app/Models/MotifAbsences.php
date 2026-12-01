<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOTIF_ABSENCES.
 */
class MotifAbsences extends Model
{
    protected $table = 'motif_absences';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_motif',
        'lib_motif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_motif' => 'decimal:4',
        ];
    }
}
