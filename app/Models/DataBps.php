<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataBps extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tahun',
        'jumlah_penduduk',
        'luas_wilayah',
        'laju_pertumbuhan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tahun' => 'integer',
        'jumlah_penduduk' => 'integer',
        'luas_wilayah' => 'decimal:2',
        'laju_pertumbuhan' => 'decimal:2',
    ];

    /**
     * Get formatted population number.
     */
    public function getFormattedPopulationAttribute(): string
    {
        return number_format($this->jumlah_penduduk, 0, ',', '.');
    }

    /**
     * Get formatted area.
     */
    public function getFormattedAreaAttribute(): string
    {
        return number_format($this->luas_wilayah, 2, ',', '.') . ' km²';
    }

    /**
     * Get formatted growth rate.
     */
    public function getFormattedGrowthRateAttribute(): string
    {
        return $this->laju_pertumbuhan ? $this->laju_pertumbuhan . '%' : 'N/A';
    }

    /**
     * Scope to filter by year.
     */
    public function scopeByYear($query, int $year)
    {
        return $query->where('tahun', $year);
    }

    /**
     * Scope to get latest data.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('tahun', 'desc');
    }

    /**
     * Scope to get available years.
     */
    public function scopeAvailableYears($query)
    {
        return $query->select('tahun')
                    ->distinct()
                    ->orderBy('tahun', 'desc');
    }
}
