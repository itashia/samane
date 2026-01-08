<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class LocationService
{
    public static function getProvinces(): Collection
    {
        return Cache::remember('provinces', 3600, function () {
            $path = public_path('provinces.json');
            return collect(json_decode(file_get_contents($path), true));
        });
    }

    public static function getCities(): Collection
    {
        return Cache::remember('cities', 3600, function () {
            $path = public_path('cities.json');
            return collect(json_decode(file_get_contents($path), true));
        });
    }

    public static function getCitiesByProvince(int $provinceId): Collection
    {
        return Cache::remember("cities_province_{$provinceId}", 3600, function () use ($provinceId) {
            return self::getCities()->where('province_id', $provinceId);
        });
    }

    public static function getProvinceName(int $id): ?string
    {
        return self::getProvinces()->firstWhere('id', $id)['name'] ?? null;
    }

    public static function getCityName(int $id): ?string
    {
        return self::getCities()->firstWhere('id', $id)['name'] ?? null;
    }
}
