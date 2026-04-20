<?php

namespace App\Exports;

use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    public function __construct(private Request $request)
    {}
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Student::filter($this->request)->with('viloyat', 'tuman', 'maxalla', 'university')->get();
    }

    public function headings(): array
    {
        return ['Tr', 'FIO', 'Viloyat', 'Tuman','Maxalla', 'Universitet'];
    }

    public function map($student): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $student->full_name,
            $student->viloyat?->name,
            $student->tuman,
            $student->maxalla?->name,
            $student->university?->name];
    }

    private function getStatus($student)
    {
        if ($student->is_employer) {
            return 'Doimiy band';
        }
        if ($student->is_self_employed) {
            return "O'z o'zini band qilgan";
        }
        if (!$student->is_employer && !$student->is_self_employed) {
            return 'Ishsiz';
        }
    }
}
