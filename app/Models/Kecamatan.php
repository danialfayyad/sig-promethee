<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'WADMKC',
        'NAMOBJ',
        'kode_wilayah',
        'jumlah_penduduk',
        'kepadatan_penduduk',
        'geom',
    ];

    public function fasilitasKesehatan()
    {
        return $this->hasMany(FasilitasKesehatan::class, 'kecamatan_id', 'id');
    }

    public function kriteriaPenilaian()
    {
        return $this->hasOne(KriteriaPenilaian::class, 'kecamatan_id', 'id');
    }

    public function hasilPromethee()
    {
        return $this->hasOne(HasilPromethee::class, 'kecamatan_id', 'id');
    }

    public function scopeSearchName(Builder $query, string $term): Builder
    {
        $operator = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';

        return $query->where('WADMKC', $operator, "%{$term}%");
    }

    public static function findByNameCaseInsensitive(?string $name): ?self
    {
        $trimmed = trim((string) $name);
        if ($trimmed === '') {
            return null;
        }

        $candidates = [$trimmed];
        $withoutPrefix = trim((string) preg_replace('/^kecamatan\s+/i', '', $trimmed));
        if ($withoutPrefix !== '' && strcasecmp($withoutPrefix, $trimmed) !== 0) {
            $candidates[] = $withoutPrefix;
        }

        $isPgsql = DB::getDriverName() === 'pgsql';

        foreach ($candidates as $candidate) {
            $match = $isPgsql
                ? static::whereRaw('"WADMKC" ILIKE ?', [$candidate])->first()
                : static::whereRaw('LOWER(WADMKC) = LOWER(?)', [$candidate])->first();

            if ($match) {
                return $match;
            }
        }

        return null;
    }

    public static function findByCoordinates(float $lat, float $lon): ?self
    {
        if (DB::getDriverName() !== 'pgsql') {
            return null;
        }

        $inside = static::whereNotNull('geom')
            ->whereRaw('ST_Intersects(geom, ST_SetSRID(ST_MakePoint(?, ?), 4326))', [$lon, $lat])
            ->first();

        if ($inside) {
            return $inside;
        }

        return static::whereNotNull('geom')
            ->orderByRaw('geom <-> ST_SetSRID(ST_MakePoint(?, ?), 4326)', [$lon, $lat])
            ->first();
    }
}
