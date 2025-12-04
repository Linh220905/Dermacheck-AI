<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'hotline',
        'address',
        'city',
        'district',
        'latitude',
        'longitude',
        'description',
        'specialties',
        'working_hours',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    /**
     * Tìm phòng khám gần nhất dựa trên tọa độ
     */
    public static function findNearby($latitude, $longitude, $limit = 10)
    {
        return self::where('is_active', true)
            ->selectRaw('*, 
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance', 
                [$latitude, $longitude, $latitude])
            ->having('distance', '<', 50) // Trong vòng 50km
            ->orderBy('distance')
            ->limit($limit)
            ->get();
    }

    /**
     * Tìm phòng khám theo thành phố
     */
    public static function findByCity($city, $limit = 20)
    {
        return self::where('is_active', true)
            ->where('city', 'like', "%{$city}%")
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /**
     * Tìm phòng khám theo quận/huyện
     */
    public static function findByDistrict($district, $limit = 20)
    {
        return self::where('is_active', true)
            ->where('district', 'like', "%{$district}%")
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }
}
