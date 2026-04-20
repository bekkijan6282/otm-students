<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportsController extends Controller
{
    public function exportStudents(Request $request)
    {
        ini_set('memory_limit', '256M');

        $date = Carbon::today()->format('Y-m-d H:i:s');
        return Excel::download(new StudentsExport($request), "Talabalar-$date.xlsx");
    }
}
