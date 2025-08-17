<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Parties Type Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 40px;
            color: #333;
        }

        .header {
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 0;
            font-size: 12px;
        }

        .header .date {
            text-align: right;
        }

        .info-text {
            text-align: center;
            margin-bottom: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #666;
            padding: 8px 10px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Gst Bills – All Parties Type Report</h2>
        <p>Prepared by: SK Developer</p>
        <p class="date">Date: {{ $date }}</p>
    </div>

    <p class="info-text">
        I am a professional web developer (Core PHP, Laravel, CodeIgniter, MySQL, API etc.) with 7+ years of experience.  
        If you need any website-related work or consultation, feel free to contact.
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Parties Type Name</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($parties as $value)
                <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->parties_type_name }}</td>
                    <td>{{ date('d-m-Y h:i A', strtotime($value->created_at)) }}</td>
                    <td>{{ date('d-m-Y h:i A', strtotime($value->updated_at)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
