<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FEMIGRATION.
 */
class Femigration extends Model
{
    protected $table = 'femigration';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'num_fich',
        'num_chan',
        'num_site',
        'refmaranc',
        'numchananc',
        'numsiteanc',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_chan' => 'decimal:4',
            'num_site' => 'decimal:4',
            'numchananc' => 'decimal:4',
            'numsiteanc' => 'decimal:4',
        ];
    }
}
