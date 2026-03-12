<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Regional Report - {{ $region->name }}</title>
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
            border-bottom: 3px solid #0d9488;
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
            font-weight: bold;
            padding: 6px 10px;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            width: 30%;
        }
        
        .info-value {
            display: table-cell;
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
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
            width: 25%;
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
        
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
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
        
        .page-break {
            page-break-after: always;
        }
        
        .summary-box {
            background-color: #f0fdfa;
            border: 2px solid #0d9488;
            border-radius: 4px;
            padding: 15px;
            margin: 15px 0;
        }
        
        .summary-text {
            font-size: 10px;
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">ERLMS</div>
        <div class="subtitle">Education Resource & Learning Management System</div>
        <div class="subtitle">Ministry of Education, Science and Technology</div>
        <div class="report-title">Regional Report: {{ $region->name }} Region</div>
        <div class="report-meta">
            Generated on: {{ date('F d, Y \a\t H:i') }} | 
            Report Code: {{ $region->code }}-{{ date('Ymd-His') }}
        </div>
    </div>

    <!-- Regional Information -->
    <div class="section">
        <div class="section-title">Regional Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Region Name</div>
                <div class="info-value">{{ $region->name }} Region</div>
            </div>
            <div class="info-row">
                <div class="info-label">Region Code</div>
                <div class="info-value">{{ $region->code }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Description</div>
                <div class="info-value">{{ $region->description ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Districts</div>
                <div class="info-value">{{ $stats['total_districts'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Wards</div>
                <div class="info-value">{{ $stats['total_wards'] }}</div>
            </div>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="section">
        <div class="section-title">Key Statistics</div>
        <div class="stats-grid">
            <div class="stat-row">
                <div class="stat-cell">
                    <span class="stat-value">{{ number_format($stats['total_schools']) }}</span>
                    <span class="stat-label">Total Schools</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ number_format($stats['total_teachers']) }}</span>
                    <span class="stat-label">Active Teachers</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ number_format($stats['total_students']) }}</span>
                    <span class="stat-label">Active Students</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ number_format($stats['total_infrastructure']) }}</span>
                    <span class="stat-label">Infrastructure Items</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="section">
        <div class="summary-box">
            <div class="section-title" style="background: transparent; border: none; padding: 0; margin-bottom: 10px;">Executive Summary</div>
            <div class="summary-text">
                <p style="margin-bottom: 8px;">
                    <strong>{{ $region->name }} Region</strong> comprises {{ $stats['total_districts'] }} districts 
                    with {{ $stats['total_wards'] }} wards, serving a total of {{ number_format($stats['total_schools']) }} educational institutions.
                </p>
                <p style="margin-bottom: 8px;">
                    The region employs {{ number_format($stats['total_teachers']) }} active teachers who educate 
                    {{ number_format($stats['total_students']) }} students across all levels.
                </p>
                <p>
                    Infrastructure assessment shows {{ number_format($stats['total_infrastructure']) }} documented items 
                    supporting the educational operations within the region.
                </p>
            </div>
        </div>
    </div>

    <!-- Schools List -->
    @if($schools->count() > 0)
    <div class="section page-break">
        <div class="section-title">Schools in {{ $region->name }} Region</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 30%;">School Name</th>
                    <th style="width: 15%;">Type</th>
                    <th style="width: 15%;">Ownership</th>
                    <th style="width: 20%;">Location</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schools as $index => $school)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $school->name }}</strong></td>
                    <td>{{ ucfirst($school->type) }}</td>
                    <td>{{ ucfirst($school->ownership) }}</td>
                    <td>{{ $school->ward?->name }}, {{ $school->ward?->district?->name }}</td>
                    <td>
                        @if($school->status === 'operational')
                            <span class="badge badge-success">Operational</span>
                        @elseif($school->status === 'under_construction')
                            <span class="badge badge-warning">Under Construction</span>
                        @elseif($school->status === 'closed')
                            <span class="badge badge-danger">Closed</span>
                        @else
                            <span class="badge badge-info">{{ ucfirst($school->status) }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>{{ $region->name }} Region Report | Page <span class="pagenum"></span></p>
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

