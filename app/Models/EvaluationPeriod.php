<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationPeriod extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'collaborator_id',
        'period_name',
        'commitment',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relación con el colaborador
     */
    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class);
    }

    /**
     * Relación con los puntajes de indicadores
     */
    public function indicatorScores(): HasMany
    {
        return $this->hasMany(IndicatorScore::class);
    }

    /**
     * Obtener todos los puntajes como array asociativo
     */
    public function getScoresArray(): array
    {
        $scores = [];
        foreach ($this->indicatorScores as $score) {
            $scores[$score->indicator_id] = $score->score;
        }
        return $scores;
    }

    /**
     * Establecer un puntaje para un indicador
     */
    public function setScore(string $indicatorId, int $score): IndicatorScore
    {
        return $this->indicatorScores()->updateOrCreate(
            ['indicator_id' => $indicatorId],
            ['score' => $score]
        );
    }
}
