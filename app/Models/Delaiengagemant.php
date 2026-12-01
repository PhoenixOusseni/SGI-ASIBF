<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DELAIENGAGEMANT.
 */
class Delaiengagemant extends Model
{
    protected $table = 'delaiengagemant';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_del',
        'delaidecaiss_fich',
        'delaijustif_fich',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_del' => 'integer',
            'delaidecaiss_fich' => 'decimal:4',
            'delaijustif_fich' => 'decimal:4',
        ];
    }
}
