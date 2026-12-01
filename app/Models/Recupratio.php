<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RECUPRATIO.
 */
class Recupratio extends Model
{
    protected $table = 'recupratio';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'idratio',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'idratio' => 'decimal:4',
        ];
    }
}
