<?php

namespace App\Http\Controllers;

use App\Exports\{
    UsersExport,
    UsersTemplateExport,
    SchoolsExport,
    SchoolsTemplateExport,
    TeachersExport,
    StudentsExport,
    InfrastructureExport,
    AssetsExport
};
use App\Imports\{
    UsersImport,
    SchoolsImport,
    TeachersImport,
    StudentsImport,
    InfrastructureImport,
    AssetsImport
};
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class ImportExportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | USERS Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportUsers(Request $request)
    {
        $filters = $request->only(['role', 'status', 'school_id']);
        $filename = 'users_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new UsersExport($filters), $filename);
    }

    public function downloadUsersTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Add headings
        $headings = [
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
        
        foreach ($headings as $key => $heading) {
            $sheet->setCellValue(['column' => $key + 1, 'row' => 1], $heading);
        }
        
        // Add sample row
        $sampleData = [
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
        ];
        
        foreach ($sampleData as $key => $value) {
            $sheet->setCellValue(['column' => $key + 1, 'row' => 2], $value);
        }
        
        // Style header row
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        $sheet->getStyle('1:1')->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('1:1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('1:1')->getFill()->getStartColor()->setARGB('FF0D9488');
        
        // Set column widths
        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Return the file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'users_import_template.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function importUsers(Request $request)
    {
        return $this->processImport($request, new UsersImport(), 'users.index', 'users');
    }

    /*
    |--------------------------------------------------------------------------
    | SCHOOLS Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportSchools(Request $request)
    {
        $filters = $request->only(['region_id', 'district_id', 'ward_id', 'ownership_type', 'school_level']);
        $filename = 'schools_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new SchoolsExport($filters), $filename);
    }

    public function downloadSchoolsTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Add headings
        $headings = [
            'name',
            'registration_number',
            'ownership_type',
            'school_level',
            'phone',
            'email',
            'address',
            'ward_id',
            'established_year',
            'status',
        ];
        
        foreach ($headings as $key => $heading) {
            $sheet->setCellValue(['column' => $key + 1, 'row' => 1], $heading);
        }
        
        // Add sample row
        $sampleData = [
            'Mwera Secondary School',
            'REG-2024-001',
            'public',
            'secondary',
            '+255712345678',
            'mwera@school.go.tz',
            'P.O. Box 123, Musoma',
            '1',
            '2015',
            'active',
        ];
        
        foreach ($sampleData as $key => $value) {
            $sheet->setCellValue(['column' => $key + 1, 'row' => 2], $value);
        }
        
        // Style header row
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        $sheet->getStyle('1:1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('1:1')->getFill()->getStartColor()->setARGB('FF14B8A6');
        $sheet->getStyle('1:1')->getFont()->getColor()->setARGB('FFFFFFFF');
        
        // Set column widths
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Return the file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'schools_import_template.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    public function importSchools(Request $request)
    {
        return $this->processImport($request, new SchoolsImport(), 'schools.index', 'schools');
    }

    /*
    |--------------------------------------------------------------------------
    | TEACHERS Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportTeachers(Request $request)
    {
        $filters = $request->only(['school_id', 'status', 'gender', 'subject_specialization']);
        $filename = 'teachers_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new TeachersExport($filters), $filename);
    }

    public function importTeachers(Request $request)
    {
        return $this->processImport($request, new TeachersImport(), 'teachers.index', 'teachers');
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENTS Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportStudents(Request $request)
    {
        $filters = $request->only(['school_id', 'gender', 'has_disability', 'disability_type']);
        $filename = 'students_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new StudentsExport($filters), $filename);
    }

    public function importStudents(Request $request)
    {
        return $this->processImport($request, new StudentsImport(), 'students.index', 'students');
    }

    /*
    |--------------------------------------------------------------------------
    | INFRASTRUCTURE Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportInfrastructure(Request $request)
    {
        $filters = $request->only(['school_id', 'category', 'condition', 'status']);
        $filename = 'infrastructure_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new InfrastructureExport($filters), $filename);
    }

    public function importInfrastructure(Request $request)
    {
        return $this->processImport($request, new InfrastructureImport(), 'infrastructure.index', 'infrastructure items');
    }

    /*
    |--------------------------------------------------------------------------
    | ASSETS Import/Export
    |--------------------------------------------------------------------------
    */

    public function exportAssets(Request $request)
    {
        $filters = $request->only(['school_id', 'asset_type', 'condition', 'status']);
        $filename = 'assets_export_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new AssetsExport($filters), $filename);
    }

    public function importAssets(Request $request)
    {
        return $this->processImport($request, new AssetsImport(), 'assets.index', 'assets');
    }

    /*
    |--------------------------------------------------------------------------
    | UNIFIED Import Page
    |--------------------------------------------------------------------------
    */

    public function showImportForm($entity = 'users')
    {
        $validEntities = ['users', 'schools', 'teachers', 'students', 'infrastructure', 'assets'];
        
        if (!in_array($entity, $validEntities)) {
            abort(404);
        }

        return view('import-export.import', compact('entity'));
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHOD - Process Import
    |--------------------------------------------------------------------------
    */

    protected function processImport(Request $request, $importClass, $redirectRoute, $entityName)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);

        try {
            Excel::import($importClass, $request->file('file'));

            $importedCount = $importClass->getImportedCount();
            $failures = $importClass->getFailures();
            $errors = $importClass->getErrors();

            if (count($failures) > 0 || count($errors) > 0) {
                // Partial success or failure
                $errorMessages = [];
                
                foreach ($failures as $failure) {
                    $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
                }
                
                foreach ($errors as $error) {
                    $errorMessages[] = $error;
                }

                return back()->with([
                    'warning' => "{$importedCount} {$entityName} imported successfully, but some rows had errors.",
                    'import_errors' => $errorMessages,
                ]);
            }

            return redirect()->route($redirectRoute)->with('success', "{$importedCount} {$entityName} imported successfully!");
            
        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
