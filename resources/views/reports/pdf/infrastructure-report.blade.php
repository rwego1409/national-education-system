<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Infrastructure Report</title>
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
            width: 20%;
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
        
        .badge-new {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .badge-good {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-fair {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge-poor {
            background-color: #fed7aa;
            color: #9a3412;
        }
        
        .badge-critical {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .badge-condemned {
            background-color: #e5e7eb;
            color: #374151;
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
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">ERLMS</div>
        <div class="subtitle">Education Resource & Learning Management System</div>
        <div class="subtitle">Ministry of Education, Science and Technology</div>
        <div class="report-title">Infrastructure Condition Report</div>
        <div class="report-meta">
            Generated on: {{ date('F d, Y \a\t H:i') }} | 
            Total Items: {{ $infrastructure->count() }}
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="section">
        <div class="section-title">Condition Summary</div>
        <div class="stats-grid">
            <div class="stat-row">
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['by_condition']['new'] ?? 0 }}</span>
                    <span class="stat-label">New</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['by_condition']['good'] ?? 0 }}</span>
                    <span class="stat-label">Good</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['by_condition']['fair'] ?? 0 }}</span>
                    <span class="stat-label">Fair</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['by_condition']['poor'] ?? 0 }}</span>
                    <span class="stat-label">Poor</span>
                </div>
                <div class="stat-cell">
                    <span class="stat-value">{{ $stats['by_condition']['critical'] ?? 0 }}</span>
                    <span class="stat-label">Critical</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Breakdown -->
    @if($stats['by_category']->count() > 0)
    <div class="section">
        <div class="section-title">By Category</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">Category</th>
                    <th style="width: 25%; text-align: center;">Count</th>
                    <th style="width: 25%; text-align: center;">Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['by_category'] as $category => $count)
                <tr>
                    <td><strong>{{ ucfirst($category) }}</strong></td>
                    <td style="text-align: center;">{{ $count }}</td>
                    <td style="text-align: center;">{{ round(($count / $infrastructure->count()) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Detailed Infrastructure List -->
    @if($infrastructure->count() > 0)
    <div class="section">
        <div class="section-title">Infrastructure Items</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 25%;">Item Name</th>
                    <th style="width: 15%;">Category</th>
                    <th style="width: 25%;">School</th>
                    <th style="width: 15%;">Location</th>
                    <th style="width: 15%;">Condition</th>
                </tr>
            </thead>
            <tbody>
                @foreach($infrastructure as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->name ?? $item->category }}</strong></td>
                    <td>{{ ucfirst($item->category) }}</td>
                    <td>{{ $item->school?->name ?? 'N/A' }}</td>
                    <td>{{ $item->ward?->name ?? 'N/A' }}</td>
                    <td>
                        @if($item->condition === 'new')
                            <span class="badge badge-new">New</span>
                        @elseif($item->condition === 'good')
                            <span class="badge badge-good">Good</span>
                        @elseif($item->condition === 'fair')
                            <span class="badge badge-fair">Fair</span>
                        @elseif($item->condition === 'poor')
                            <span class="badge badge-poor">Poor</span>
                        @elseif($item->condition === 'critical')
                            <span class="badge badge-critical">Critical</span>
                        @else
                            <span class="badge badge-condemned">{{ ucfirst($item->condition) }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Key Findings -->
    <div class="section">
        <div class="summary-box">
            <div class="section-title" style="background: transparent; border: none; padding: 0; margin-bottom: 10px;">Key Findings</div>
            <div style="font-size: 10px; line-height: 1.8;">
                <p style="margin-bottom: 8px;">
                    <strong>Total Infrastructure Items:</strong> {{ $infrastructure->count() }} items documented across all locations.
                </p>
                @if(($stats['by_condition']['critical'] ?? 0) > 0)
                <p style="margin-bottom: 8px; color: #991b1b;">
                    ⚠️ <strong>Critical Attention Required:</strong> {{ $stats['by_condition']['critical'] }} items in critical condition require immediate attention.
                </p>
                @endif
                @if(($stats['by_condition']['poor'] ?? 0) > 0)
                <p style="margin-bottom: 8px; color: #9a3412;">
                    ⚠️ <strong>Poor Condition:</strong> {{ $stats['by_condition']['poor'] }} items in poor condition need maintenance.
                </p>
                @endif
                @if(($stats['by_condition']['good'] ?? 0) > 0 || ($stats['by_condition']['new'] ?? 0) > 0)
                <p style="color: #065f46;">
                    ✓ <strong>Good Standing:</strong> {{ ($stats['by_condition']['good'] ?? 0) + ($stats['by_condition']['new'] ?? 0) }} items in good or new condition.
                </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Infrastructure Report | Generated {{ date('F d, Y') }}</p>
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

