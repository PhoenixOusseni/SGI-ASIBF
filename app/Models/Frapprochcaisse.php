<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FRAPPROCHCAISSE.
 */
class Frapprochcaisse extends Model
{
    protected $table = 'frapprochcaisse';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'retourtotal',
        'liquidtotal',
        'justifnliquidtotal',
        'njustiftotal',
        'rembtotal',
        'soldeprec',
        'totalrecperiode',
        'totalrecgnle',
        'totaldecfe',
        'totaldec_b',
        'solderapp',
        'mcheque',
        'etc',
        'erc',
        'rcc',
        're',
        'observ',
        'surplus',
        'manquant',
        'njustifanttotal',
        'scumul',
        'justifnliquidanttotal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'retourtotal' => 'decimal:3',
            'liquidtotal' => 'decimal:3',
            'justifnliquidtotal' => 'decimal:3',
            'njustiftotal' => 'decimal:3',
            'rembtotal' => 'decimal:3',
            'soldeprec' => 'decimal:3',
            'totalrecperiode' => 'decimal:3',
            'totalrecgnle' => 'decimal:3',
            'totaldecfe' => 'decimal:3',
            'totaldec_b' => 'decimal:3',
            'solderapp' => 'decimal:3',
            'mcheque' => 'decimal:3',
            'etc' => 'decimal:3',
            'erc' => 'decimal:3',
            'rcc' => 'decimal:3',
            're' => 'decimal:3',
            'observ' => 'decimal:3',
            'surplus' => 'decimal:3',
            'manquant' => 'decimal:3',
            'njustifanttotal' => 'decimal:3',
            'scumul' => 'decimal:3',
            'justifnliquidanttotal' => 'decimal:3',
        ];
    }
}
