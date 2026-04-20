<?php

namespace App\Http\Controllers;

use App\Imports\ViloyatExtractImport;
use App\Models\Maxalla;
use App\Models\Tuman;
use App\Models\Viloyat;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExtractTumanExcelController extends Controller
{
    private array $list = [];

    public function index()
    {
        set_time_limit(3600);
        $import = new ViloyatExtractImport();
        $filePath = public_path('files/viloyat-excel.xlsx');

        Excel::import($import, $filePath);
        for($i=1;$i<count($import->data);$i++)
        {
            $this->setListData($import->data[$i]);
        }

        for($i=0;$i<count($this->list);$i++){
            $viloyat = Viloyat::create(['name' => $this->list[$i]['region_name']]);
            for($j=0;$j<count($this->list[$i]['districts']);$j++){
                $tuman = Tuman::create(['name' => $this->list[$i]['districts'][$j]['district_name'], 'viloyat_id' => $viloyat->id, 'code' => $this->list[$i]['districts'][$j]['soato']]);
                for($x=0;$x<count($this->list[$i]['districts'][$j]['maxallas']);$x++){
                    Maxalla::create([
                        'tuman_id' => $tuman->id,
                        'name' => $this->list[$i]['districts'][$j]['maxallas'][$x]['maxalla_name'],
                        'code' => $this->list[$i]['districts'][$j]['maxallas'][$x]['maxalla_code'],
                    ]);
                }
            }
        }

        return response()->json(['data' => $this->list]);
    }

    private function findRegion(string $region_name): ?int
    {
        for($i=0;$i<count($this->list);$i++) {
            if ($this->list[$i]['region_name'] === $region_name) {
                return $i;
            }
        }

        return null;
    }

    private function findDistrict(int $regionIndex, string $district_name): ?int
    {
        for($i=0;$i<count($this->list[$regionIndex]['districts']);$i++) {
            if ($this->list[$regionIndex]['districts'][$i]['district_name'] === $district_name) {
                return $i;
            }
        }
        return null;
    }
    private function setListData($data): void
    {
        $regionIndex = $this->findRegion($data[1]);
        if ($regionIndex === null) {
            $this->list[] = ["region_name" => $data[1], 'districts' => [
                [
                    'district_name' => $data[2],
                    'soato' => $data[7],
                    'maxallas' => [
                        [
                            'maxalla_name' => $data[10],
                            'maxalla_code' => $data[8],
                        ],
                    ],
                ]
            ]];
        } else {
            $districtIndex = $this->findDistrict($regionIndex, $data[2]);
            if ($districtIndex === null) {
                $this->list[$regionIndex]['districts'][] = [
                    'district_name' => $data[2],
                    'soato' => $data[7],
                    'maxallas' => [
                        [
                            'maxalla_name' => $data[10],
                            'maxalla_code' => $data[8],
                        ],
                    ]
                ];
            } else {
                $this->list[$regionIndex]['districts'][$districtIndex]['maxallas'][] = [
                    'maxalla_name' => $data[10],
                    'maxalla_code' => $data[8],
                ];
            }
        }
    }

}
