<!DOCTYPE html>
<html>
<head>
    <title>Panelists Print</title>

    <style>
        
        @page {
            size: auto;
            margin: 15mm;
        }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 40px;
            color: #000;
            line-height: 1.4;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 0;
        }

        h2 {
            text-align: center;
            font-size: 20px;
            margin-top: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        h3 {
            text-align: left;
            margin-top: 50px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #444;
            font-size: 18px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 50px;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #444;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #e9e9e9;
            font-weight: 600;
        }

        tr:nth-child(even) td {
            background: #f9f9f9;
        }

        p.center-text {
            text-align: center;
            font-size: 15px;
        }

        .page-break {
                page-break-before: always;
            }

    </style>
</head>
<body>

    <h1>Technological University of the Philippines</h1>
    <h2>Active Research Panelists</h2>

    @if($panelists->isEmpty())
        <p class="center-text">No active panelists found for this campus.</p>
    @else
        <p class="center-text">
            <strong>Campus:</strong> {{ optional($panelists->first()->campus)->campus_name ?? 'N/A' }}
        </p>
    @endif

    @php
        $grouped = [];

        foreach ($panelists as $panel) {
            if ($panel->panelistThematicAreas->isEmpty()) {
                $grouped['Uncategorized'][] = $panel;
            } else {
                foreach ($panel->panelistThematicAreas as $area) {
                    $grouped[$area->area][] = $panel;
                }
            }
        }
    @endphp

    @forelse($grouped as $area => $members)
        <div class="page-break"></div>

        <h3>Expertise Area: {{ $area }}</h3>

        <table>
            <thead>
                <tr>
                    <th style="width: 40%;">Name</th>
                    <th style="width: 30%;">Username</th>
                    <th style="width: 30%;">Password</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $panel)
                    <tr>
                        <td>{{ $panel->first_name }} {{ $panel->middle_name }} {{ $panel->last_name }}</td>
                        <td>{{ $panel->username }}</td>
                        <td>{{ Crypt::decryptString($panel->encrypted_password) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <span><strong>Printed by:</strong> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span><br>
            <span><strong>Date Printed:</strong> {{ now()->format('F d, Y - h:i A') }}</span>
        </div>

    @empty
        <p class="center-text">No active panelists found for this campus.</p>
        <div class="footer">
            <span><strong>Printed by:</strong> {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span><br>
            <span><strong>Date Printed:</strong> {{ now()->format('F d, Y - h:i A') }}</span>
        </div>
    @endforelse

</body>
</html>
