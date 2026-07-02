<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AnggotaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::where('role', 'anggota')
            ->select('name', 'email', 'nim', 'prodi', 'no_hp', 'status_keanggotaan')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'NIM',
            'Program Studi',
            'No. HP',
            'Status'
        ];
    }
}