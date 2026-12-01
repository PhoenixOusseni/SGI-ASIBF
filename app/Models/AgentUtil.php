<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AGENT_UTIL.
 */
class AgentUtil extends Model
{
    protected $table = 'agent_util';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'nom',
        'prenom',
        'nom_utilsateur',
        'matri_emp',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code' => 'integer',
        ];
    }
}
