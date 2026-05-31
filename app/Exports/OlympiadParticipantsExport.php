<?php

namespace App\Exports;

use App\Models\OlympiadApplicatio;
use Maatwebsite\Excel\Concerns\FromCollection;

class OlympiadParticipantsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return OlympiadApplicatio::all();
    }
}
