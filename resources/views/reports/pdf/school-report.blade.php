<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>School Report - {{ $school->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0D9488;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #0D9488;
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #0D9488;
            color: white;
            padding: 8px 12px;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            width: 35%;
            padding: 6px 10px;
            background: #f3f4f6;
            font-weight: bold;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-value {
            display: table-cell;
            padding: 6px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .stats-row {
            display: table-row;
        }
        .stat-box {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #0D9488;
            display: block;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #f3f4f6;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #e5e7eb;
            font-size: 10px;
        }
        td {
            padding: 8px;
            border: 1px solid #e5e7eb;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-orange { background: #fed7aa; color: #9a3412; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>SCHOOL PERFORMANCE REPORT</h1>
        <p style="font-size: 18px; font-weight: bold; color: #0D9488;">{{ $school->name }}</p>
        <p>{{ $school->ward?->district?->name ?? 'N/A' }} District, {{ $school->ward?->district?->region?->name ?? 'N/A' }} Region</p>
        <p>Generated: {{ date('F d, Y') }} at {{ date('H:i') }}</p>
    </div>

    <!-- School Information -->
    <div class="section">
        <div class="section-title">School Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">School Code</div>
                <div class="info-value">{{ $school->code ?? $school->school_prem ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">EMIS Code</div>
                <div class="info-value">{{ $school->emis_code ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Type</div>
                <div class="info-value">{{ ucfirst($school->type ?? 'N/A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Ownership</div>
                <div class="info-value">{{ ucfirst($school->ownership ?? 'N/A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value">{{ ucfirst($school->status ?? 'N/A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Ward</div>
                <div class="info-value">{{ $school->ward?->name ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="section">
        <div class="section-title">Key Statistics</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <span class="stat-value">{{ $stats['total_teachers'] }}</span>
                    <span class="stat-label">Teachers</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value">{{ $stats['total_students'] }}</span>
                    <span class="stat-label">Students</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value">{{ $school->classroom_count ?? 0 }}</span>
                    <span class="stat-label">Classrooms</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value">{{ $infrastructure->count() }}</span>
                    <span class="stat-label">Infrastructure</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Gender Distribution -->
    <div class="section">
        <div class="section-title">Gender Distribution</div>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th style="text-align: center;">Male</th>
                    <th style="text-align: center;">Female</th>
                    <th style="text-align: center;">Total</th>
                    <th style="text-align: center;">% Female</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Teachers</td>
                    <td style="text-align: center;">{{ $stats['male_teachers'] }}</td>
                    <td style="text-align: center;">{{ $stats['female_teachers'] }}</td>
                    <td style="text-align: center;">{{ $stats['total_teachers'] }}</td>
                    <td style="text-align: center;">
                        {{ $stats['total_teachers'] > 0 ? round(($stats['female_teachers'] / $stats['total_teachers']) * 100, 1) : 0 }}%
                    </td>
                </tr>
                <tr>
                    <td>Students</td>
                    <td style="text-align: center;">{{ $stats['male_students'] }}</td>
                    <td style="text-align: center;">{{ $stats['female_students'] }}</td>
                    <td style="text-align: center;">{{ $stats['total_students'] }}</td>
                    <td style="text-align: center;">
                        {{ $stats['total_students'] > 0 ? round(($stats['female_students'] / $stats['total_students']) * 100, 1) : 0 }}%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Infrastructure Condition -->
    <div class="section">
        <div class="section-title">Infrastructure Condition Summary</div>
        <table>
            <thead>
                <tr>
                    <th>Condition</th>
                    <th style="text-align: center;">Count</th>
                    <th style="text-align: center;">Percentage</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge badge-green">New</span></td>
                    <td style="text-align: center;">{{ $infraConditions['new'] }}</td>
                    <td style="text-align: center;">
                        {{ $infrastructure->count() > 0 ? round(($infraConditions['new'] / $infrastructure->count()) * 100, 1) : 0 }}%
                    </td>
                </tr>
                <tr>
                    <td><span class="badge badge-green">Good</span></td>
                    <td style="text-align: center;">{{ $infraConditions['good'] }}</td>
                    <td style="text-align: center;">
                        {{ $infrastructure->count() > 0 ? round(($infraConditions['good'] / $infrastructure->count()) * 100, 1) : 0 }}%
                    </td>
                </tr>
                <tr>
                    <td><span class="badge badge-yellow">Fair</span></td>
                    <td style="text-align: center;">{{ $infraConditions['fair'] }}</td>
                    <td style="text-align: center;">
                        {{ $infrastructure->count() > 0 ? round(($infraConditions['fair'] / $infrastructure->count()) * 100, 1) : 0 }}%
                    </td>
                </tr>
                <tr>
                    <td><span class="badge badge-orange">Poor</span></td>
                    <td style="text-align: center;">{{ $infraConditions['poor'] }}</td>
                    <td style="text-align: center;">
                        {{ $infrastructure->count() > 0 ? round(($infraConditions['poor'] / $infrastructure->count()) * 100, 1) : 0 }}%
                    </td>
                </tr>
                <tr>
                    <td><span class="badge badge-red">Critical</span></td>
                    <td style="text-align: center;">{{ $infraConditions['critical'] }}</td>
                    <td style="text-align: center;">
                        {{ $infrastructure->count() > 0 ? round(($infraConditions['critical'] / $infrastructure->count()) * 100, 1) : 0 }}%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Infrastructure Details -->
    @if($infrastructure->count() > 0)
    <div class="section">
        <div class="section-title">Infrastructure Details</div>
        <table>
            <thead>
                <tr>
                    <th>Item Code</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Condition</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($infrastructure as $item)
                <tr>
                    <td>{{ $item->item_code }}</td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->name ?? $item->sub_category }}</td>
                    <td>
                        <span class="badge 
                            {{ $item->condition == 'new' || $item->condition == 'good' ? 'badge-green' : 
                               ($item->condition == 'fair' ? 'badge-yellow' : 
                               ($item->condition == 'poor' ? 'badge-orange' : 'badge-red')) }}">
                            {{ ucfirst($item->condition) }}
                        </span>
                    </td>
                    <td>{{ $item->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>This report is generated automatically from the MEMAS system</p>
        <p>Ministry of Education, Science and Technology | Government of Tanzania</p>
    </div>
</body>
</html>

