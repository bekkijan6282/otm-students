<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ExtractOtmExcelImport implements ToCollection
{
    public mixed $data;

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        $this->data = $collection;
    }
}
