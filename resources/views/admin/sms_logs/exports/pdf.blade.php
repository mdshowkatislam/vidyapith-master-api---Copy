<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h3>SMS Log Report</h3>
    <table>
        <thead>
            <tr>
                <th>Sl</th>
                <th>EIIN</th>
                <th>Mobile</th>
                <th>Text</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $key => $log)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $log->eiin }}</td>
                <td>{{ $log->mobile }}</td>
                <td>{{ $log->sms_content }}</td>
                <td>{{ $log->status }}</td>
                <td>{{ $log->date_time }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
