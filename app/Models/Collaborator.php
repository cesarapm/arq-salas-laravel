<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collaborator extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'branch',
        'role',
        'area',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relación con el usuario que creó el colaborador
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relación con los períodos de evaluación
     */
    public function evaluationPeriods(): HasMany
    {
        return $this->hasMany(EvaluationPeriod::class);
    }

    /**
     * Obtener el período activo o crear uno por defecto
     */
    public function getActivePeriod(string $periodName = 'Semana Actual'): EvaluationPeriod
    {
        return $this->evaluationPeriods()
            ->firstOrCreate(
                ['period_name' => $periodName],
                ['commitment' => '']
            );
    }
}
