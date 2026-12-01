<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_CATEGORIES.
 */
class GipdCategories extends Model
{
    protected $table = 'gipd_categories';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'libellecategorie',
        'num_gcat',
    ];

}
