<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CATEGORIES.
 */
class Categories extends Model
{
    protected $table = 'categories';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_cat',
        'num_gcat',
        'libellecategorie',
    ];

}
