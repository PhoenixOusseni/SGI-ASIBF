<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SITE.
 */
class Site extends Model
{
    protected $table = 'site';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numsite',
        'num_chan',
        'code_site',
        'lib_sit',
        'lieu_site',
        'num_cptesite',
        'niv_exec_site',
        'etat_site',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_chan' => 'integer',
            'niv_exec_site' => 'integer',
        ];
    }
}
