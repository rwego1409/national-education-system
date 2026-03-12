# 🏫 National Education System - Tanzania

A comprehensive, hierarchically-scoped education management system built with Laravel 11, enforcing strict data access controls based on geographic and organizational hierarchy.

---

## 📋 Table of Contents

- [System Overview](#system-overview)
- [Key Features](#key-features)
- [Infrastructure vs Assets](#infrastructure-vs-assets)
- [Hierarchical Access Control](#hierarchical-access-control)
- [Test Users & Access Levels](#test-users--access-levels)
- [Installation](#installation)
- [Testing the System](#testing-the-system)
- [Technology Stack](#technology-stack)

---

## 🎯 System Overview

This system manages the entire educational ecosystem of Tanzania, from national level down to individual schools, with strict hierarchical access control ensuring users only see and manage data within their jurisdiction.

### Geographic Hierarchy

```
Tanzania (National)
  └── Region (e.g., Mara, Kilimanjaro)
      └── District (e.g., Musoma Urban, Moshi Urban)
          └── Ward (e.g., Nyamuswa, Kiusa)
              └── School (e.g., Nyamuswa Primary)
```

### User Roles

1. **Super Admin** - Full system access (MoEST/President's Office)
2. **AEM** (Afisa Elimu Mkoa) - Regional Education Manager
3. **AET** (Afisa Elimu Tarafa) - District Education Officer
4. **AEK** (Afisa Elimu Kata) - Ward Education Officer
5. **Headteacher** - School Principal/Manager
6. **Teacher** - Classroom Teacher
7. **Student** - Enrolled Student

---

## 🔑 Key Features

### ✅ Core Functionality

- **User Management**: Full CRUD with hierarchical filtering, import/export
- **School Management**: Schools, enrollment, infrastructure tracking
- **Staff Management**: Teachers, assignments, performance tracking
- **Student Management**: Enrollment, special needs tracking, performance
- **Infrastructure Management**: Buildings, classrooms, sanitation facilities (fixed assets)
- **Asset Management**: Computers, furniture, books, equipment (movable assets)
- **Reporting System**: PDF reports with charts and analytics
- **Dashboard Analytics**: Interactive charts with Chart.js
- **Advanced Filtering**: Filter by school, location, status, condition, disability

### 🔒 Security Features

- **Hierarchical Access Control**: Users only see data within their scope
- **Laravel Policies**: Centralized authorization logic
- **Eloquent Scopes**: Automatic query filtering (`byUserHierarchy()`)
- **Spatie Permissions**: Role-based access control
- **Soft Deletes**: Data recovery and audit trails

### 📊 Reporting

- **School Performance Reports** (PDF with charts)
- **Regional Summary Reports** (PDF with statistics)
- **Infrastructure Reports** (PDF with condition analysis)
- **Staff Allocation Reports** (PDF with distribution)
- **Dashboard Analytics** (Interactive browser charts)
- **6 Analytics Report Types** (Enrollment, Gender, Performance, etc.)

---

## 🏗️ Infrastructure vs Assets

### 🏛️ Infrastructure (Fixed, Immovable)

Infrastructure represents **permanent, fixed structures** that cannot be moved:

| Category | Examples | Tracked Attributes |
|----------|----------|-------------------|
| **Classrooms** | Standard classroom, Science lab, Computer lab | Capacity, condition, year built |
| **Sanitation** | Toilets, latrines, washrooms | Type (boys/girls), condition |
| **Buildings** | Administration block, library, dormitories | Size, condition, year built |
| **Facilities** | Sports fields, assembly halls, dining halls | Capacity, condition |
| **Utilities** | Water systems, electricity, walls, gates | Status, condition |

**Database Table**: `infrastructure_items`  
**Model**: `InfrastructureItem`  
**Access**: Routes under `/infrastructure`

### 📦 Assets (Movable, Assignable)

Assets represent **movable equipment and materials** that can be assigned or transferred:

| Category | Examples | Tracked Attributes |
|----------|----------|-------------------|
| **ICT Equipment** | Computers, printers, projectors, tablets | Serial number, warranty, assigned user |
| **Furniture** | Desks, chairs, tables, cabinets | Quantity, condition, location |
| **Books & Materials** | Textbooks, library books, stationery | Quantity, subject, grade level |
| **Laboratory Equipment** | Microscopes, beakers, chemicals | Serial number, condition, location |
| **Sports Equipment** | Footballs, nets, athletics gear | Quantity, condition |
| **Vehicles** | School buses, motorcycles | Registration, maintenance schedule |

**Database Table**: `assets`  
**Model**: `Asset`  
**Access**: Routes under `/assets`

### Key Differences

| Aspect | Infrastructure | Assets |
|--------|---------------|--------|
| **Mobility** | Fixed, cannot be moved | Movable, can be transferred |
| **Assignment** | Location-based only | Can be assigned to specific users |
| **Tracking** | By location and condition | By serial number, warranty, value |
| **Maintenance** | Structural repairs, inspections | Servicing, warranty claims |
| **Value** | Estimated replacement cost | Purchase price, depreciation |
| **Lifespan** | 20-50+ years | 3-10 years |

---

## 🔐 Hierarchical Access Control

### Access Rules

Every user can **ONLY** access data within their assigned scope:

| Role | Can See | Example |
|------|---------|---------|
| **Super Admin** | ALL regions, districts, wards, schools | Entire Tanzania |
| **Regional Manager (AEM)** | Their region + all sub-levels | All of Mara Region |
| **District Officer (AET)** | Their district + all wards/schools | Musoma Urban District only |
| **Ward Officer (AEK)** | Their ward + all schools | Nyamuswa Ward only |
| **Headteacher** | Their school only | Nyamuswa Primary only |
| **Teacher** | Their assigned students/classes | Students in their classes |
| **Student** | Their own data only | Own grades, attendance |

### Implementation

```php
// Automatic hierarchical filtering
$schools = School::byUserHierarchy()->get();
$students = User::whereHas('roles', fn($q) => $q->where('name', 'student'))
    ->byUserHierarchy()
    ->get();
$assets = Asset::byUserHierarchy()->get();
```

### User Scope Storage

Each user has a `user_scopes` record that defines their jurisdiction:

```php
UserScope {
  user_id: 5
  region_id: 1      // Mara Region
  district_id: 1    // Musoma Urban
  ward_id: null     // Can see ALL wards in district
  school_id: null   // Can see ALL schools in district
}
```

---

## 👥 Test Users & Access Levels

**Default Password for ALL users**: `password`

### 🔑 Super Admin (National Level)

```
Email:    admin@moest.go.tz
Password: password
Access:   ENTIRE SYSTEM (all regions, districts, wards, schools)
Can:      • Create regions/districts/wards/schools
          • Manage all users nationwide
          • Generate reports for any location
          • Import/export data
```

---

### 🏛️ MARA REGION HIERARCHY

#### Regional Manager (AEM)
```
Email:    aem@mara.go.tz
Password: password
Scope:    ENTIRE MARA REGION
Can See:  • All 3 districts in Mara (Musoma Urban, Bunda, Serengeti)
          • All wards in these districts
          • All schools in these wards
Cannot:   • Access Kilimanjaro or other regions
          • Create regions
```

#### District Manager - Musoma Urban (AET)
```
Email:    aet@musoma.go.tz
Password: password
Scope:    MUSOMA URBAN DISTRICT ONLY
Can See:  • Nyamuswa Ward only
          • Nyamuswa Primary & Secondary schools
Cannot:   • Access Bunda District (even though it's in Mara)
          • Access other Mara districts
```

#### District Manager - Bunda (AET)
```
Email:    aet@bunda.go.tz
Password: password
Scope:    BUNDA DISTRICT ONLY
Can See:  • Bunda Central Ward
          • Bunda Primary School
Cannot:   • Access Musoma Urban District
```

#### Ward Officer - Nyamuswa (AEK)
```
Email:    aek@nyamuswa.go.tz
Password: password
Scope:    NYAMUSWA WARD ONLY
Can See:  • Nyamuswa Primary School
          • Nyamuswa Secondary School
          • All students/staff in these schools
Cannot:   • Access Bunda Ward or other wards
```

#### Headteacher - Nyamuswa Primary
```
Email:    head@nyamuswaprimary.sc.tz
Password: password
Scope:    NYAMUSWA PRIMARY SCHOOL ONLY
Can See:  • All students in Nyamuswa Primary (20 students)
          • All staff in Nyamuswa Primary (5 teachers + self)
          • All infrastructure/assets in this school
Cannot:   • Access Nyamuswa Secondary (next door)
          • View ward/district/regional data
```

#### Headteacher - Nyamuswa Secondary
```
Email:    head@nyamuswasecondary.sc.tz
Password: password
Scope:    NYAMUSWA SECONDARY SCHOOL ONLY
Can See:  • Students in Nyamuswa Secondary
          • Staff in Nyamuswa Secondary
Cannot:   • Access Nyamuswa Primary
```

#### Headteacher - Bunda Primary
```
Email:    head@bundaprimary.sc.tz
Password: password
Scope:    BUNDA PRIMARY SCHOOL ONLY
Can See:  • 15 students in Bunda Primary
          • 3 teachers in Bunda Primary
Cannot:   • Access any Musoma schools
```

---

### 🏔️ KILIMANJARO REGION HIERARCHY

#### Regional Manager (AEM)
```
Email:    aem@kilimanjaro.go.tz
Password: password
Scope:    ENTIRE KILIMANJARO REGION
Can See:  • All Kilimanjaro districts
          • All Kilimanjaro schools
Cannot:   • Access Mara Region data (completely isolated)
```

#### District Manager - Moshi Urban (AET)
```
Email:    aet@moshi.go.tz
Password: password
Scope:    MOSHI URBAN DISTRICT ONLY
Can See:  • Kiusa Ward
          • Moshi Primary School
Cannot:   • Access other Kilimanjaro districts
          • Access Mara Region
```

#### Headteacher - Moshi Primary
```
Email:    head@moshiprimary.sc.tz
Password: password
Scope:    MOSHI PRIMARY SCHOOL ONLY
Can See:  • 25 students in Moshi Primary
          • 4 teachers in Moshi Primary
Cannot:   • Access any Mara schools
```

---

### 👨‍🏫 Teachers (Sample Credentials)

**Nyamuswa Primary Teachers (5 teachers)**:
```
teacher1@nyamuswaprimary.sc.tz
teacher2@nyamuswaprimary.sc.tz
teacher3@nyamuswaprimary.sc.tz
teacher4@nyamuswaprimary.sc.tz
teacher5@nyamuswaprimary.sc.tz
All passwords: password
```

**Bunda Primary Teachers (3 teachers)**:
```
teacher1@bundaprimary.sc.tz
teacher2@bundaprimary.sc.tz
teacher3@bundaprimary.sc.tz
```

**Moshi Primary Teachers (4 teachers)**:
```
teacher1@moshiprimary.sc.tz
teacher2@moshiprimary.sc.tz
teacher3@moshiprimary.sc.tz
teacher4@moshiprimary.sc.tz
```

---

### 🎓 Students (Sample Credentials)

**Nyamuswa Primary Students (20 students)**:
```
student1@nyamuswaprimary.sc.tz
student2@nyamuswaprimary.sc.tz
...
student20@nyamuswaprimary.sc.tz
All passwords: password
```

**Bunda Primary Students (15 students)**:
```
student1@bundaprimary.sc.tz
...
student15@bundaprimary.sc.tz
```

**Moshi Primary Students (25 students)**:
```
student1@moshiprimary.sc.tz
...
student25@moshiprimary.sc.tz
```

---

## 🚀 Installation

### Prerequisites

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Setup Steps

```bash
# 1. Clone repository
git clone <repository-url>
cd national-education-system

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Configure database (.env file)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=education_system
DB_USERNAME=root
DB_PASSWORD=your_password

# 5. Run migrations
php artisan migrate

# 6. Seed test data
php artisan db:seed --class=ComprehensiveTestSeeder

# 7. Build frontend assets
npm run build

# 8. Start development server
php artisan serve
```

Visit: `http://127.0.0.1:8000`

---

## 🧪 Testing the System

### Test Scenarios

#### Scenario 1: Regional Manager Isolation
```
1. Login as: aem@mara.go.tz
2. Go to Schools listing
3. ✅ Should see: Nyamuswa Primary, Nyamuswa Secondary, Bunda Primary (3 schools)
4. ❌ Should NOT see: Moshi Primary (different region)

5. Login as: aem@kilimanjaro.go.tz
6. Go to Schools listing
7. ✅ Should see: Moshi Primary only
8. ❌ Should NOT see: Any Mara schools
```

#### Scenario 2: District Officer Boundaries
```
1. Login as: aet@musoma.go.tz (Musoma District)
2. Go to Schools listing
3. ✅ Should see: Nyamuswa Primary, Nyamuswa Secondary (Musoma schools)
4. ❌ Should NOT see: Bunda Primary (different district in same region)

5. Try to access Bunda Primary directly: /schools/{bunda_id}
6. ✅ Should get: 403 Forbidden error
```

#### Scenario 3: Headteacher School-Level
```
1. Login as: head@nyamuswaprimary.sc.tz
2. Go to Students listing
3. ✅ Should see: 20 students from Nyamuswa Primary only
4. Go to Teachers listing
5. ✅ Should see: 5 teachers from Nyamuswa Primary only
6. Try to access student from Nyamuswa Secondary
7. ✅ Should get: 403 Forbidden or empty list
```

#### Scenario 4: Infrastructure vs Assets
```
1. Login as: head@nyamuswaprimary.sc.tz
2. Go to Infrastructure (/infrastructure)
3. ✅ Should see: Classrooms, Toilets (fixed structures)
4. Go to Assets (/assets)
5. ✅ Should see: Computers, Desks, Books (movable items)
6. Note: Different categories and tracking fields
```

#### Scenario 5: PDF Reports with Hierarchy
```
1. Login as: aem@mara.go.tz
2. Go to Reports → Regional Summary → Mara Region → Download
3. ✅ Should generate: PDF with all Mara statistics
4. Try to access Kilimanjaro report URL directly
5. ✅ Should get: 403 Forbidden
```

#### Scenario 6: Filters Maintain Hierarchy
```
1. Login as: aet@musoma.go.tz
2. Go to Infrastructure listing
3. Use School filter dropdown
4. ✅ Dropdown should show: Only Musoma schools (2 schools)
5. ❌ Should NOT show: Bunda schools or Kilimanjaro schools
```

#### Scenario 7: Import/Export Respects Scope
```
1. Login as: aet@musoma.go.tz
2. Go to Users → Import/Export → Export
3. ✅ Should export: Only users in Musoma District
4. ❌ Should NOT export: Users from other districts
```

#### Scenario 8: Special Needs Tracking
```
1. Login as: head@nyamuswaprimary.sc.tz
2. Go to Students
3. Apply filter: "With Special Needs"
4. ✅ Should see: Students with disability_type set
5. Visual indicators: Heart icon, purple badges
```

---

## 💻 Technology Stack

### Backend
- **Framework**: Laravel 11
- **PHP**: 8.2+
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel Breeze
- **Authorization**: Spatie Laravel Permission
- **PDF Generation**: barryvdh/laravel-dompdf
- **Excel**: maatwebsite/laravel-excel

### Frontend
- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js 3.x
- **Icons**: Lucide Icons
- **Charts**: Chart.js 4.x
- **Build Tool**: Vite

### Architecture
- **Pattern**: MVC (Model-View-Controller)
- **Database**: Eloquent ORM with relationships
- **Security**: Policies, Scopes, Middleware
- **Soft Deletes**: Enabled on all models
- **Timestamps**: Automatic created_at/updated_at

---

## 📁 Project Structure

```
app/
├── Http/Controllers/       # All controllers with hierarchical checks
├── Models/                 # Eloquent models with HierarchicalScope trait
├── Policies/               # Authorization policies
├── Traits/                 # HierarchicalScope trait
├── Exports/                # Excel export classes
├── Imports/                # Excel import classes
database/
├── migrations/             # Database schema
├── seeders/                # Test data seeders
resources/
├── views/                  # Blade templates
│   ├── layouts/            # Main app layout with dynamic sidebar
│   ├── dashboards/         # Role-based dashboards
│   ├── schools/            # School CRUD views
│   ├── students/           # Student management
│   ├── infrastructure/     # Infrastructure management
│   ├── assets/             # Asset management (NEW)
│   └── reports/            # PDF report templates
├── css/                    # Tailwind CSS
└── js/                     # Alpine.js components
routes/
└── web.php                 # All application routes with role middleware
```

---

## 📊 Database Summary

### Core Tables
- `users` - All system users (staff, students, admins)
- `user_scopes` - Hierarchical access definitions
- `roles` / `permissions` - Spatie permission tables
- `regions` - Top-level geographic divisions
- `districts` - Second-level divisions
- `wards` - Third-level divisions
- `schools` - Educational institutions

### Resource Tables
- `infrastructure_items` - Fixed structures (buildings, classrooms)
- `assets` - Movable items (computers, furniture) ⭐ NEW
- `infrastructure_maintenance_logs` - Maintenance tracking
- `infrastructure_inspections` - Inspection records
- `infrastructure_audit_logs` - Audit trails

---

## 🎯 System Statistics (Test Data)

```
Users Created:      80+
  - Super Admins:   1
  - Regional (AEM): 2
  - District (AET): 3
  - Ward (AEK):     1
  - Headteachers:   4
  - Teachers:       12
  - Students:       60+

Regions:            2 (Mara, Kilimanjaro)
Districts:          3 (Musoma Urban, Bunda, Moshi Urban)
Wards:              4
Schools:            5
Infrastructure:     6+ items
Assets:             7+ items ⭐ NEW
```

---

## 🔒 Security Checklist

- [x] All queries use `byUserHierarchy()` scope
- [x] All controllers verify `canAccessResource()`
- [x] All dropdowns filtered by user scope
- [x] PDF reports enforce hierarchical access
- [x] Import/export respects user jurisdiction
- [x] No direct access to unauthorized data
- [x] Soft deletes for audit trail
- [x] Created_by/Updated_by tracking

---

## 📝 License

Proprietary - Ministry of Education, Science and Technology, Tanzania

---

## 👥 Support

For technical support or questions, contact the development team.

**System Version**: 2.5.0  
**Last Updated**: December 11, 2025  
**Status**: Production Ready ✅

---

## 🎉 Quick Start

```bash
# Fresh install with test data
php artisan migrate:fresh
php artisan db:seed --class=ComprehensiveTestSeeder
npm run build
php artisan serve

# Login with any test account
Email: admin@moest.go.tz
Password: password
```

**Happy Testing!** 🚀
