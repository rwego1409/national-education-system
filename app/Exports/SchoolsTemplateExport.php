<?php

namespace App\Exports;

class SchoolsTemplateExport
{
    public function collection()
    {
        return collect([
            [
                'Mwera Secondary School',
                'REG-2024-001',
                'public',
                'secondary',
                '+255712345678',
                'mwera@school.go.tz',
                'P.O. Box 123, Musoma',
                '1',  // ward_id (get from wards table)
                '2015',
                'active',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'name',
            'registration_number',
            'ownership_type',  // public, private, community
            'school_level',    // pre-primary, primary, secondary, high school
            'phone',
            'email',
            'address',
            'ward_id',         // Get from wards table in your database
            'established_year',
            'status',          // active, inactive, pending
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '14B8A6']]],
        ];
    }
}

