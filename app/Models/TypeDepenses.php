<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TYPE_DEPENSES.
 */
class TypeDepenses extends Model
{
    protected $table = 'type_depenses';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_type',
        'lib_type',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_type' => 'integer',
        ];
    }
}
