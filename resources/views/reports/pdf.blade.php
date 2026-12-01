<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Mural Inspection Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .urgent {
            color: #dc2626;
            font-weight: bold;
        }

        .scheduled {
            color: #ca8a04;
            font-weight: bold;
        }

        .routine {
            color: #16a34a;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>

<body>

    <h1>Mural Inspection Report</h1>

    <p class="subtitle">
        Public Mural Condition Monitoring System
    </p>

    <table>
        <thead>
            <tr>
                <th>Mural Code</th>
                <th>Mural Name</th>
                <th>Site Type</th>
                <th>Inspection Date</th>
                <th>Condition</th>
                <th>Affected Area</th>
                <th>Priority</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($inspections as $inspection)
                <tr>
                    <td>{{ $inspection->mural_code }}</td>
                    <td>{{ $inspection->mural_name }}</td>
                    <td>{{ $inspection->site_type }}</td>
                    <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                    <td>{{ $inspection->condition }}</td>
                    <td>{{ $inspection->affected_area_percent }}%</td>

                    <td class="{{ strtolower($inspection->follow_up_priority) }}">
                        {{ $inspection->follow_up_priority }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        No inspection records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
