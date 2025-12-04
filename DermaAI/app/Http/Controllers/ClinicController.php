<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClinicController extends Controller
{
    /**
     * Hiển thị danh sách phòng khám
     */
    public function index()
    {
        $clinics = Clinic::where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get();
        
        return view('clinics.index', compact('clinics'));
    }

    /**
     * Tìm phòng khám theo vị trí
     */
    public function search(Request $request)
    {
        try {
            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $city = $request->input('city');
            $district = $request->input('district');
            $address = $request->input('address');

            if ($latitude && $longitude) {
                // Tìm theo tọa độ
                $clinics = Clinic::findNearby($latitude, $longitude);
            } elseif ($city) {
                // Tìm theo thành phố
                $clinics = Clinic::findByCity($city);
            } elseif ($district) {
                // Tìm theo quận/huyện
                $clinics = Clinic::findByDistrict($district);
            } elseif ($address) {
                // Tìm theo chuỗi địa chỉ/tên
                $clinics = Clinic::where('is_active', true)
                    ->where(function ($q) use ($address) {
                        $q->where('address', 'like', "%{$address}%")
                          ->orWhere('name', 'like', "%{$address}%")
                          ->orWhere('city', 'like', "%{$address}%")
                          ->orWhere('district', 'like', "%{$address}%");
                    })
                    ->orderBy('city')
                    ->orderBy('name')
                    ->limit(20)
                    ->get();
            } else {
                // Trả về tất cả phòng khám
                $clinics = Clinic::where('is_active', true)
                    ->orderBy('city')
                    ->orderBy('name')
                    ->limit(20)
                    ->get();
            }

            return response()->json([
                'success' => true,
                'clinics' => $clinics
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching clinics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tìm kiếm phòng khám'
            ], 500);
        }
    }

    /**
     * Hiển thị modal tư vấn bác sĩ
     */
    public function consultation()
    {
        return view('clinics.consultation');
    }

    /**
     * Lấy danh sách thành phố có phòng khám
     */
    public function getCities()
    {
        $cities = Clinic::where('is_active', true)
            ->distinct()
            ->pluck('city')
            ->sort()
            ->values();
        
        return response()->json([
            'success' => true,
            'cities' => $cities
        ]);
    }

    /**
     * Lấy danh sách quận/huyện theo thành phố
     */
    public function getDistricts(Request $request)
    {
        $city = $request->input('city');
        
        $districts = Clinic::where('is_active', true)
            ->where('city', $city)
            ->distinct()
            ->pluck('district')
            ->filter()
            ->sort()
            ->values();
        
        return response()->json([
            'success' => true,
            'districts' => $districts
        ]);
    }
}
