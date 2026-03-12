<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Staff Allocation Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid: #0d9488;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0d9488;
            margin-bottom: 5px;
        }
        
        .subtitle {
            font-size: 10px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
            margin: 10px 0;
        }
        
        .report-meta {
            font-size: 9px;
            color: #666;
        }
        
        .section {
            margin: 20px 0;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #0d9488;
            margin-bottom: 10px;
            padding: 8px 10px;
            background-color: #f0fdfa;
            border-left: 4px solid #0d9488;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        
        .stat-row {
            display: table-row;
        }
        
        .stat-cell {
            display: table-cell;
            padding: 15px;
            text-align: center;
            border: 2px solid #e5e7eb;
            background-color: #f9fafb;
            width: 33.33%;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #0d9488;
            display: block;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        th {
            background-color: #0d9488;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }
        
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        
        .badge-teacher {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .badge-headteacher {
            background-color: #fce7f3;
            color: #9f1239;
        }
        
        .badge-male {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .badge-female {
            background-color: #fce7f3;
            color: #9f1239;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #666;
            padding: 10px 0;
            border-top: 1px solid #e5e7eb;
        }
        
        .summary-box {
            background-color: #f0fdfa;
            border: 2px solid #0d9488;
            border-radius: 4px;
            padding: 15px;
            margin: 15px 0;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">ERLMS</div>
        <div class="subtitle">Education Resource & Learning Management System</div>
        <div class="subtitle">Ministry of Education, Science and Technology</div>
        <div class="report-title">Staff Allocation Report</div>
        <div class="report-meta">
            Generated on: {{ date('F d, Y \a\t H:i') }} | 
            Total Staff: {{ $staff->count() }}
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="section">
        <div class="section-title">Staff Summary</div>
        <div class="stats-grid">
            <div class="stat-row">
                <div class="stat-cell">
                    <span class="stat-value">{{ $staff->count() }}</span>
                    <span class="stat-label">Total Staff</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['male'] }}</span>
                    <span class="stat-label">Male</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['female'] }}</span>
                    <span class="stat-label">Female</span>
                </div>
            </div>
        </div>
    </div>

    <!-- By Role -->
    @if($stats['by_role']->count() > 0)
    <div class="section">
        <div class="section-title">Staff by Role</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">Role</th>
                    <th style="width: 25%; text-align: center;">Count</th>
                    <th style="width: 25%; text-align: center;">Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['by_role'] as $role => $count)
                <tr>
                    <td><strong>{{ ucfirst(str_replace('_', ' ', $role)) }}</strong></td>
                    <td style="text-align: center;">{{ $count }}</td>
                    <td style="text-align: center;">{{ round(($count / $staff->count()) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- By School -->
    @if($staffBySchool->count() > 0)
    <div class="section">
        <div class="section-title">Staff Distribution by School</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 45%;">School</th>
                    <th style="width: 20%; text-align: center;">Teachers</th>
                    <th style="width: 15%; text-align: center;">Male</th>
                    <th style="width: 15%; text-align: center;">Female</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffBySchool as $index => $schoolStaff)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $schoolStaff['school']->name }}</strong></td>
                    <td style="text-align: center;">{{ $schoolStaff['staff']->count() }}</td>
                    <td style="text-align: center;">{{ $schoolStaff['staff']->where('gender', 'M')->count() }}</td>
                    <td style="text-align: center;">{{ $schoolStaff['staff']->where('gender', 'F')->count() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Detailed Staff List -->
    <div class="section page-break">
        <div class="section-title">Staff Directory</div>
        @if($staff->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">Name</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 15%;">Role</th>
                    <th style="width: 10%;">Gender</th>
                    <th style="width: 25%;">School</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staff as $index => $member)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->email }}</td>
                    <td>
                        @php
                            $role = $member->roles->first()?->name ?? 'No Role';
                            $roleClass = $role === 'headteacher' ? 'badge-headteacher' : 'badge-teacher';
                        @endphp
                        <span class="badge {{ $roleClass }}">{{ ucfirst(str_replace('_', ' ', $role)) }}</span>
                    </td>
                    <td style="text-align: center;">
                        <span class="badge {{ $member->gender === 'M' ? 'badge-male' : 'badge-female' }}">
                            {{ $member->gender === 'M' ? 'Male' : 'Female' }}
                        </span>
                    </td>
                    <td>{{ $member->scope?->school?->name ?? 'Unassigned' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="text-align: center; padding: 40px 20px; background-color: #f9fafb; border: 1px dashed #d1d5db; border-radius: 4px;">
            <p style="font-size: 12px; color: #6b7280; margin-bottom: 8px;">
                <strong>No Staff Members Found</strong>
            </p>
            <p style="font-size: 10px; color: #9ca3af;">
                There are no active teaching staff assigned to the selected school.
            </p>
        </div>
        @endif
    </div>

    <!-- Key Insights -->
    <div class="section">
        <div class="summary-box">
            <div class="section-title" style="background: transparent; border: none; padding: 0; margin-bottom: 10px;">Key Insights</div>
            <div style="font-size: 10px; line-height: 1.8;">
                @if($staff->count() > 0)
                    <p style="margin-bottom: 8px;">
                        <strong>Total Staff Members:</strong> {{ $staff->count() }} active teaching staff across all monitored schools.
                    </p>
                    <p style="margin-bottom: 8px;">
                        <strong>Gender Distribution:</strong> {{ $stats['male'] }} male ({{ round(($stats['male'] / $staff->count()) * 100, 1) }}%) 
                        and {{ $stats['female'] }} female ({{ round(($stats['female'] / $staff->count()) * 100, 1) }}%) staff members.
                    </p>
                    @if($staffBySchool->count() > 0)
                    <p style="margin-bottom: 8px;">
                        <strong>School Coverage:</strong> Staff distributed across {{ $staffBySchool->count() }} schools.
                    </p>
                    @endif
                    <p>
                        <strong>Average Staff per School:</strong> {{ $staffBySchool->count() > 0 ? round($staff->count() / $staffBySchool->count(), 1) : 0 }} staff members.
                    </p>
                @else
                    <p style="margin-bottom: 8px; color: #9a3412;">
                        <strong>No Staff Data:</strong> No active teaching staff found for the selected criteria.
                    </p>
                    <p style="font-size: 9px; color: #666;">
                        This may indicate that no staff members are currently assigned to the selected school, 
                        or the school does not have any active teachers or headteachers registered in the system.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Staff Allocation Report | Generated {{ date('F d, Y') }}</p>
        <p>Ministry of Education, Science and Technology - Education Resource & Learning Management System</p>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $size = 9;
            $font = $fontMetrics->getFont("DejaVu Sans");
            $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 35;
            $pdf->page_text($x, $y, $text, $font, $size);
        }
    </script>
</body>
</html>

