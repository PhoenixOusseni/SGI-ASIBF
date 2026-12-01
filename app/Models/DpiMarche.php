<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DPI_MARCHE.
 */
class DpiMarche extends Model
{
    protected $table = 'dpi_marche';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_dpi',
        'ref_mar',
    ];

}
