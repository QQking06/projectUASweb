<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;

class PaymentsExport implements FromCollection
{
    public function collection()
    {
        return Payment::select('student_id','class_id','jumlah','metode','status','tanggal')->get();
    }
}
