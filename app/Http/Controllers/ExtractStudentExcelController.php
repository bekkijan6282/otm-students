<?php

namespace App\Http\Controllers;

use App\Imports\StudentExtractImport;
use App\Models\Student;
use App\Models\Tuman;
use App\Models\Viloyat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ExtractStudentExcelController extends Controller
{
    public function index() {
        set_time_limit(3600);
        $import = new StudentExtractImport();
        $filePath = public_path('files/personal.xlsx');
        $regions = Viloyat::all();
        $districts = Tuman::all();

        Excel::import($import, $filePath);

        $createData = [];

        for($i=1;$i<count($import->data);$i++) {
            $hududKir = $this->latinToCyrillic($import->data[$i][2]);
            $tumanKir = $this->latinToCyrillic($import->data[$i][3]);
            $pinfl = strval($import->data[$i][10]);
            $createData[] = [
                'full_name' => $import->data[$i][1],
                'region_id' => $regions->where('name', $hududKir)->first() ? $regions->where('name', $hududKir)->first()?->id : 14,
                'district_id' => $districts->where('name', $tumanKir)->first()?->id,
                'hudud' => $hududKir,
                'tuman' => $tumanKir,
                'phone_number' => $import->data[$i][7],
                'edu_type' => $import->data[$i][8],
                'speciality' => $import->data[$i][9],
                'pinfl' => $import->data[$i][10],
                'birthday' => strlen(strval($import->data[$i][10])) === 14 ? $this->generateBirthdayFromPinfl($pinfl) : null,
                'otm_nomi' => $import->data[$i][11],
                'otm_hududi' => $import->data[$i][12],
                'is_other_otm' => $import->data[$i][13] === 'Бошқа ҳудуддаги ОТМ',
                'company_stir' => $import->data[$i][14],
                'company_name' => $import->data[$i][15],
                'rank' => $import->data[$i][16],
                'gender' => in_array($pinfl[0], [3,5]) ? 'M' : 'F',
            ];
        }

//        $chunks = array_chunk($createData, 2000);
//
//        foreach($chunks as $chunk) {
//            DB::table('students')->insert($chunk);
//        }

        return response()->json([
            'data' => $createData,
        ]);
    }

    private function generateBirthdayFromPinfl(string $pinfl): string {

        $date = "$pinfl[3]$pinfl[4]-$pinfl[1]$pinfl[2]";

        if (in_array($pinfl[0], [3,4])) {
            $date = "19$pinfl[5]$pinfl[6]-".$date;
        } else if (in_array($pinfl[0], [5,6])) {
            $date = "20$pinfl[5]$pinfl[6]-".$date;
        }

        return $date;
    }

    protected function latinToCyrillic($text) {
        $latinToCyrillicMap = [
            'a' => 'а', 'b' => 'б', 'v' => 'в', 'g' => 'г', 'd' => 'д', 'e' => 'е',
            'yo' => 'ё', 'zh' => 'ж', 'z' => 'з', 'i' => 'и', 'y' => 'й', 'k' => 'к',
            'l' => 'л', 'm' => 'м', 'n' => 'н', 'o' => 'о', 'p' => 'п', 'r' => 'р',
            's' => 'с', 't' => 'т', 'u' => 'у', 'f' => 'ф', 'h' => 'х', 'ts' => 'ц',
            'ch' => 'ч', 'sh' => 'ш', 'shch' => 'щ', 'y' => 'ы', 'yu' => 'ю',
            'ya' => 'я', 'j' => 'ж', 'q' => 'Қ', "o‘" => 'ў', 'h' => 'ҳ',
            // Uppercase letters
            'A' => 'А', 'B' => 'Б', 'V' => 'В', 'G' => 'Г', 'D' => 'Д', 'E' => 'Е',
            'Yo' => 'Ё', 'Zh' => 'Ж', 'Z' => 'З', 'I' => 'И', 'Y' => 'Й', 'K' => 'К',
            'L' => 'Л', 'M' => 'М', 'N' => 'Н', 'O' => 'О', 'P' => 'П', 'R' => 'Р',
            'S' => 'С', 'T' => 'Т', 'U' => 'У', 'F' => 'Ф', 'H' => 'Х', 'Ts' => 'Ц',
            'Ch' => 'Ч', 'Sh' => 'Ш', 'Shch' => 'Щ', 'Y' => 'Ы', 'Yu' => 'Ю',
            'Ya' => 'Я', 'J' => 'Ж', "G'" => 'Ғ', 'Q' => 'Қ', 'viloyati' => 'вилояти', 'shahri' => 'шаҳар', 'Buxoro' => 'Бухоро',
            'Kogon' => 'Когон', 'Shofirkon' => 'Шофиркон', 'Peshku' => 'Пешку', 'Jondor' => 'Жондор', 'G‘ijduvon' => 'Ғиждувон',
            'Romitan' => 'Ромитан', 'Olot' => 'Олот', 'Vobkent' => 'Вобкент', 'Qorako‘l' => 'Қоракўл', 'Qorovulbozor' => 'Қоровулбозор',

        ];

        // Apply replacements, considering multi-character sequences first
        uksort($latinToCyrillicMap, function($a, $b) {
            return strlen($b) - strlen($a);
        });

        return str_replace(array_keys($latinToCyrillicMap), array_values($latinToCyrillicMap), $text);
    }
}
