<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SECTIONS.
 */
class Sections extends Model
{
    protected $table = 'sections';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_sect',
        'lib_sect',
        'numid_sect',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numid_sect' => 'integer',
        ];
    }
}
