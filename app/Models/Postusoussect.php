<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.POSTUSOUSSECT.
 */
class Postusoussect extends Model
{
    protected $table = 'postusoussect';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_post',
        'sou_ref_soussect',
        'ref_soussect',
    ];

}
