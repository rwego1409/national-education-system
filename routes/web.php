<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Landing
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Test route - verify tenant detection
Route::get('/test-tenant', function () {
    $tenant = tenant();
    return response()->json([
        'status' => 'OK',
        'tenant' => $tenant ? [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'subdomain' => $tenant->subdomain,
        ] : 'No tenant (main domain)',
        'host' => request()->getHost(),
    ]);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Global Quick Search
    |--------------------------------------------------------------------------
    */
    Route::get('/search/people', [\App\Http\Controllers\GlobalSearchController::class, 'people'])->name('search.people');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN ONLY
    |--------------------------------------------------------------------------
    | System-wide configuration (Regions, Users, Logs, Reports)
    */
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('regions', App\Http\Controllers\RegionController::class);
        Route::resource('users', App\Http\Controllers\UserController::class);
        
        // Import/Export Users
        Route::get('/import-export/users/export', [App\Http\Controllers\ImportExportController::class, 'exportUsers'])->name('users.export');
        Route::get('/import-export/users/template', [App\Http\Controllers\ImportExportController::class, 'downloadUsersTemplate'])->name('users.template');
        Route::get('/import-export/users/import', [App\Http\Controllers\ImportExportController::class, 'showImportForm'])->name('users.import');
        Route::post('/import-export/users/import', [App\Http\Controllers\ImportExportController::class, 'importUsers'])->name('users.import.process');
        
        Route::resource('activity-logs', App\Http\Controllers\ActivityLogController::class)->only(['index', 'show']);
    });

    /*
    |--------------------------------------------------------------------------
    | IMPORT/EXPORT OPERATIONS (Hierarchical Access)
    |--------------------------------------------------------------------------
    | Export/Import for Schools, Teachers, Students, Infrastructure, Assets
    | Access controlled based on user hierarchy and scope
    */
    Route::prefix('import-export')->name('import-export.')->group(function () {
        // Unified import page (entity selector)
        Route::get('/{entity}/import', [App\Http\Controllers\ImportExportController::class, 'showImportForm'])
            ->name('show')
            ->where('entity', 'users|schools|teachers|students|infrastructure|assets');
        
        // Schools - Accessible by regional/district managers
        Route::middleware('role:super_admin|aem|aet|aek')->group(function () {
            Route::get('/schools/export', [App\Http\Controllers\ImportExportController::class, 'exportSchools'])->name('schools.export');
            Route::get('/schools/template', [App\Http\Controllers\ImportExportController::class, 'downloadSchoolsTemplate'])->name('schools.template');
            Route::post('/schools/import', [App\Http\Controllers\ImportExportController::class, 'importSchools'])->name('schools.import');
        });
        
        // Teachers - Accessible by managers and headteachers
        Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
            Route::get('/teachers/export', [App\Http\Controllers\ImportExportController::class, 'exportTeachers'])->name('teachers.export');
            Route::post('/teachers/import', [App\Http\Controllers\ImportExportController::class, 'importTeachers'])->name('teachers.import');
        });
        
        // Students - Accessible by managers, headteachers, and teachers
        Route::middleware('role:super_admin|aem|aet|aek|headteacher|teacher')->group(function () {
            Route::get('/students/export', [App\Http\Controllers\ImportExportController::class, 'exportStudents'])->name('students.export');
            Route::post('/students/import', [App\Http\Controllers\ImportExportController::class, 'importStudents'])->name('students.import');
        });
        
        // Infrastructure - Accessible by managers and headteachers
        Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
            Route::get('/infrastructure/export', [App\Http\Controllers\ImportExportController::class, 'exportInfrastructure'])->name('infrastructure.export');
            Route::post('/infrastructure/import', [App\Http\Controllers\ImportExportController::class, 'importInfrastructure'])->name('infrastructure.import');
        });
        
        // Assets - Accessible by managers and headteachers
        Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
            Route::get('/assets/export', [App\Http\Controllers\ImportExportController::class, 'exportAssets'])->name('assets.export');
            Route::post('/assets/import', [App\Http\Controllers\ImportExportController::class, 'importAssets'])->name('assets.import');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SHARED REGIONAL → DISTRICT → WARD ROLES (AEM, AET, AEK, SUPER_ADMIN)
    |--------------------------------------------------------------------------
    | These roles manage schools and approvals.
    */
    Route::middleware('role:super_admin|aem|aet|aek')->group(function () {
        Route::resource('schools', App\Http\Controllers\SchoolController::class);
        Route::resource('approvals', App\Http\Controllers\ApprovalController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | SHARED TEACHERS MANAGEMENT (AEM, AET, AEK, HEADTEACHER, SUPER_ADMIN)
    |--------------------------------------------------------------------------
    | Teachers can be managed by managers at all levels, headteachers, and super_admin.
    | Authorization checks enforced in TeacherController.
    */
    Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
        Route::resource('teachers', App\Http\Controllers\TeacherController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | AEM + SUPER_ADMIN (Regional Manager + System Admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super_admin|aem')->group(function () {
        Route::resource('districts', App\Http\Controllers\DistrictController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | AET + SUPER_ADMIN (District Manager + System Admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super_admin|aem|aet')->group(function () {
        Route::resource('wards', App\Http\Controllers\WardController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | HEADTEACHER + SUPER_ADMIN (School Manager + System Admin)
    |--------------------------------------------------------------------------
    | Manages school-level structure.
    */
    Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
        Route::resource('staff', App\Http\Controllers\StaffController::class);
        Route::resource('classes', App\Http\Controllers\ClassController::class);
        Route::resource('students', App\Http\Controllers\StudentController::class);
        Route::resource('timetable', App\Http\Controllers\TimetableController::class);
        Route::resource('announcements', App\Http\Controllers\AnnouncementController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | REPORTS (Shared Read Access)
    |--------------------------------------------------------------------------
    | Allow managers at all levels to view reports.
    */
    Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
        Route::resource('reports', App\Http\Controllers\ReportController::class)->only(['index', 'show']);
        
        // PDF Report Downloads
        Route::get('/reports/school/{school}/pdf', [App\Http\Controllers\PdfReportController::class, 'schoolReport'])->name('reports.school.pdf');
        Route::get('/reports/infrastructure/pdf', [App\Http\Controllers\PdfReportController::class, 'infrastructureReport'])->name('reports.infrastructure.pdf');
        Route::get('/reports/staff/pdf', [App\Http\Controllers\PdfReportController::class, 'staffReport'])->name('reports.staff.pdf');
        Route::get('/reports/regional/{region}/pdf', [App\Http\Controllers\PdfReportController::class, 'regionalReport'])->name('reports.regional.pdf');
    });

    /*
    |--------------------------------------------------------------------------
    | TEACHER ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:teacher')->group(function () {
        Route::resource('my-classes', App\Http\Controllers\MyClassController::class);
        Route::resource('attendance', App\Http\Controllers\AttendanceController::class);
        Route::resource('grades', App\Http\Controllers\GradeController::class);
        Route::get('timetable', [App\Http\Controllers\TeacherTimetableController::class, 'view'])
            ->name('timetable.view');
        Route::resource('submissions', App\Http\Controllers\SubmissionController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | STUDENT ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')->group(function () {
        Route::resource('courses', App\Http\Controllers\CourseController::class)->only(['index', 'show']);
        Route::resource('my-grades', App\Http\Controllers\MyGradesController::class)->only(['index', 'show']);
        Route::get('attendance', App\Http\Controllers\StudentAttendanceController::class.'@view')
            ->name('attendance.view');
        Route::get('schedule', App\Http\Controllers\StudentScheduleController::class.'@view')
            ->name('schedule.view');
        Route::resource('messages', App\Http\Controllers\MessageController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | SHARED INFRASTRUCTURE (Super Admin + AEM + AET + AEK + HEADTEACHER)
    |--------------------------------------------------------------------------
    | All roles can manage infrastructure within their scope.
    | Authorization checks enforced in InfrastructureController.
    */
    Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
        Route::resource('infrastructure', App\Http\Controllers\InfrastructureController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | SHARED ASSETS (Super Admin + AEM + AET + AEK + HEADTEACHER)
    |--------------------------------------------------------------------------
    | All roles can manage movable assets (computers, furniture, books, etc.)
    | within their scope. Authorization checks enforced in AssetController.
    */
    Route::middleware('role:super_admin|aem|aet|aek|headteacher')->group(function () {
        Route::resource('assets', App\Http\Controllers\AssetController::class);
    });
});

require __DIR__.'/auth.php';
