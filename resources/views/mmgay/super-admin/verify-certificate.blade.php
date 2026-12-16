<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate Verification</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 16px; }
        .card { max-width: 420px; margin: auto; background: #fff; border-radius: 14px; padding: 22px; }
        h2 { margin-top: 0; }
        td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
    </style>
</head>
<body>
    <div class="card">
        @if ($record)
            <h2 style="color:#15803d">✔ Certificate Verified</h2>
            <table width="100%">
                <tr><td>Registration No.</td><td>{{ $record->registration_no }}</td></tr>
                <tr><td>Name</td><td>{{ $record->owner_name }}</td></tr>
                <tr><td>Father / Husband</td><td>{{ $record->father_husband_name }}</td></tr>
                <tr><td>Plot No.</td><td>{{ $record->plot_no }}</td></tr>
                <tr><td>Village</td><td>{{ $record->village_name }}</td></tr>
                <tr><td>Block</td><td>{{ $record->block_name }}</td></tr>
                <tr><td>District</td><td>{{ $record->district_name }}</td></tr>
            </table>
        @else
            <h2 style="color:#b91c1c">✘ Record nahi mila</h2>
        @endif
    </div>
</body>
</html>