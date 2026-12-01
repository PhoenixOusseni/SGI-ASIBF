<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TYPE_ASSURANCES.
 */
class TypeAssurances extends Model
{
    protected $table = 'type_assurances';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_type',
        'libelle',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_type' => 'decimal:4',
        ];
    }
}
