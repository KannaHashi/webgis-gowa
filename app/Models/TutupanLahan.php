<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class TutupanLahan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tutupan_lahan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tahun',
        'nama_layer',
        'deskripsi',
        'file_citra',
        'file_geojson',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tahun' => 'integer',
    ];

    /**
     * Get the URL for the citra file.
     */
    public function getCitraUrlAttribute(): ?string
    {
        return $this->file_citra ? Storage::url($this->file_citra) : null;
    }

    /**
     * Get the URL for the GeoJSON file.
     */
    public function getGeojsonUrlAttribute(): ?string
    {
        return $this->file_geojson ? Storage::url($this->file_geojson) : null;
    }

    /**
     * Get the GeoJSON content as array.
     */
    public function getGeojsonDataAttribute(): ?array
    {
        if (!$this->file_geojson || !Storage::exists($this->file_geojson)) {
            return null;
        }

        $content = Storage::get($this->file_geojson);
        return json_decode($content, true);
    }

    /**
     * Scope to filter by year.
     */
    public function scopeByYear($query, int $year)
    {
        return $query->where('tahun', $year);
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
