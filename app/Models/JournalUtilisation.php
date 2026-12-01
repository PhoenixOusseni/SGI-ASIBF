<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalUtilisation extends Model
{
    public $timestamps = false;

    protected $table = 'journal_utilisations';

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'libelle',
        'lien',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
