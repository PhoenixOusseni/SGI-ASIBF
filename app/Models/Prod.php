<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PROD.
 */
class Prod extends Model
{
    protected $table = 'prod';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'designation',
        'unite',
        'qute',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute' => 'decimal:4',
        ];
    }
}
