<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentIntegrationTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $viloyatId = (int)($request->viloyat_id ?? 14);
        $universityId = $request->university_id ? $request->university_id : null;
        $conditionQuery = $universityId ? "WHERE s.university_id=? " : '';
        $tumanId = $request->tuman_id ?? null;

        $bindings = [];
        if ($universityId)
            $bindings[] = $universityId;

        if ($tumanId) {
            if ($conditionQuery === '') {
                $conditionQuery .= "WHERE s.district_id=?";
            } else {
                $conditionQuery .= "AND s.district_id=?";
            }

            $bindings[] = $tumanId;
        }

        $data = DB::select("SELECT 
            SUM(CASE WHEN is_self_employed = false AND is_employer = false THEN 1 ELSE NULL END) AS not_employed, 
            SUM(CASE WHEN is_self_employed = true AND is_employer = false THEN 1 ELSE NULL END) AS self_employed,
            SUM(CASE WHEN is_employer = true THEN 1 ELSE NULL END) AS employed, u.name, s.university_id, u.viloyat_id
            FROM students s inner join universities u on u.id=(s.university_id::BIGINT) ".$conditionQuery." group by s.university_id, u.name, u.viloyat_id", $bindings);

        $tumanData = DB::select("SELECT 
            SUM(CASE WHEN is_self_employed = false AND is_employer = false THEN 1 ELSE NULL END) AS not_employed, 
            SUM(CASE WHEN is_self_employed = true AND is_employer = false THEN 1 ELSE NULL END) AS self_employed,
            SUM(CASE WHEN is_employer = true THEN 1 ELSE NULL END) AS employed, t.name, s.district_id, t.viloyat_id
            FROM students s inner join tuman t on t.id=(s.district_id::BIGINT) WHERE s.region_id=?  group by s.district_id, t.name, t.viloyat_id", [$viloyatId]);

        $viloyatData = array_filter($data, function ($item) use ($viloyatId) {
            return $item->viloyat_id === $viloyatId;
        });

        $otherData = [
            'university_id' => 0,
            'name' => 'Boshqa',
            'viloyat_id' => 0,
            'not_employed' => 0,
            'self_employed' => 0,
            'employed' => 0,
        ];
        $othersData = array_filter($data, function ($item) use ($viloyatId) {
            return $item->viloyat_id !== $viloyatId;
        });

        foreach($othersData as $otherDataItem) {
            $otherData['not_employed'] += $otherDataItem->not_employed;
            $otherData['self_employed'] += $otherDataItem->self_employed;
            $otherData['employed'] += $otherDataItem->employed;
        }
        $viloyatData[] = $otherData;

        $total = [
            'name' => 'Jami',
            'not_employed' => 0,
            'self_employed' => 0,
            'employed' => 0,
        ];
        foreach($data as $dataItem) {
            $total['not_employed'] += $dataItem->not_employed;
            $total['self_employed'] += $dataItem->self_employed;
            $total['employed'] += $dataItem->employed;
        }

        $total['total'] = Student::count();

        array_unshift($data, $total);

        $lastUpdateDate = StudentIntegrationTime::where('is_active', true)->orderBy('id', 'desc')->first();

        return response()->json([
            'data' => $data,
            'viloyat_data' => array_values($viloyatData),
            'total' => $total,
            'last_update_date' => $lastUpdateDate,
            'tuman_statistics' => $tumanData,
        ]);
    }
}
