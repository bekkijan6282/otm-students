<?php

namespace App\Http\Controllers;

use App\Imports\ExtractOtmExcelImport;
use App\Models\Tuman;
use App\Models\Viloyat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ExtractOtmExcelController extends Controller
{
    public function index() {
        set_time_limit(3600);
        $import = new ExtractOtmExcelImport();
        $regions = Viloyat::all();
        $districts = Tuman::all();

        $viloyatlar = [
            'Qoraqalpog‘iston Resp.' => 'Қорақалпоғистон Республикаси',
            'Namangan viloyati' => 'Наманган вилояти',
            'Xorazm viloyati' => 'Хоразм вилояти',
            'Qashqadaryo viloyati' => 'Қашқадарё вилояти',
            'Sirdaryo viloyati' => 'Сирдарё вилояти',
            'Toshkent viloyati' => 'Тошкент вилояти',
            'Samarqand viloyati' => 'Самарқанд вилояти',
            'Farg‘ona viloyati' => 'Фарғона вилояти',
            'Jizzax viloyati' => 'Жиззах вилояти',
            'Toshkent shahri' => 'Тошкент шаҳри',
            'Surxondaryo viloyati' => 'Сурхондарё вилояти',
            'Andijon viloyati' => 'Андижон вилояти',
            'Navoiy viloyati' => 'Навоий вилояти',
            'Buxoro viloyati' => 'Бухоро вилояти',
        ];

        $filePath = public_path('files/OTM.xls');
        Excel::import($import, $filePath);

        $data = [];

        for($i=1;$i<count($import->data);$i++) {
            $d = $import->data[$i];
            $tuman_explode = explode('-', $d[5]);
            $foundDistrict = $districts->where('code', $tuman_explode[0])->first();
            if ($foundDistrict) {
                $data[] = [
                 'otm_code' => $d[0],
                 'name' => $d[1],
                 'viloyat_id' => $regions->where('name', $viloyatlar[$d[2]])->first()->id,
                 'tuman_id' => $foundDistrict->id,
                 'type' => $d[4],
                 'ownership_type' => $d[3],
             ];
            }

        }

        DB::table('universities')->insert($data);

        return response()->json([
            'data' => $data,
        ]);
    }
}
