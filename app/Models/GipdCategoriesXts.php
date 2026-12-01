<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_CATEGORIES_XTS.
 */
class GipdCategoriesXts extends Model
{
    protected $table = 'gipd_categories_xts';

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
