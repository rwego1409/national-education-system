<?php

namespace App\Exports;

class UsersTemplateExport
{
    public function collection()
    {
        // Return sample rows
        return collect([
            [
                'John Doe',
                'john.doe@example.com',
                'password123',
                '+255712345678',
                'M',
                '1990-01-15',
                'teacher',
                'active',
                'TSC-2024-001',
                'CHK-001',
                '1',
                '1',
                '1',
                '1',
            ],
            [
                'Jane Smith',
                'jane.smith@example.com',
                'password123',
                '+255712345679',
                'F',
                '1992-05-20',
                'student',
                'active',
                '',
                '',
                '1',
                '1',
                '1',
                '1',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Password',
            'Phone',
            'Gender (M/F)',
            'Date of Birth (YYYY-MM-DD)',
            'Role (teacher/student/headteacher/etc)',
            'Status (active/inactive/pending)',
            'TSC Number (optional)',
            'Check Number (optional)',
            'Region ID',
            'District ID',
            'Ward ID',
            'School ID',
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0D9488']],
            ],
        ];
    }
}

