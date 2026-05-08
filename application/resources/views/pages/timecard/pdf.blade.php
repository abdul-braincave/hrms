<!DOCTYPE html>
<html>

<head>
    <title>Timesheet #{{ $sheet->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .header-table td {
            border: none;
            padding: 2px 5px;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Timesheet #{{ $sheet->id }}</h2>

    {{-- Basic Info --}}
    <table class="header-table">
        <tr>
            <td><strong>Code:</strong> {{ $sheet->code }}</td>
            <td><strong>Project:</strong> {{ $project->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Start Time:</strong> {{ \Carbon\Carbon::parse($sheet->start_time)->format('d M Y, H:i') }}</td>
            <td><strong>End Time:</strong> {{ \Carbon\Carbon::parse($sheet->end_time)->format('d M Y, H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Total Hours:</strong> {{ $sheet->total_hours }}</td>
            <td><strong>Status:</strong> {{ $sheet->status }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Next Work:</strong> {{ $sheet->next_work }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Description:</strong> {!! $sheet->discription !!}</td>
        </tr>
    </table>

    {{-- Activities --}}
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Activity</th>
                <th>Sub-Activity</th>
                <th>Hours</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($activities as $index => $act)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $act->activity_name }}</td>
                    <td>{{ $act->sub_activity_name }}</td>
                    <td>{{ $act->hours }}</td>
                    <td>{{ $act->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}
    </div>
</body>

</html>
