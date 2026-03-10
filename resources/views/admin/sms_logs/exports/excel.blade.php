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
