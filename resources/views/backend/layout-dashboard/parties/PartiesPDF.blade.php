<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Parties Report</title>
    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #000;
        }

        .header {
            border-bottom: 1px solid #000;
            margin-bottom: 15px;
            padding-bottom: 5px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
        }

        .header p {
            margin: 0;
            font-size: 10px;
        }

        .header .date {
            text-align: right;
        }

        .info-text {
            text-align: center;
            margin: 10px 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
        }

        thead {
            background-color: #f2f2f2;
        }

        th, td {
            border: 1px solid #444;
            padding: 4px 5px;
            font-size: 9px;
            text-align: left;
        }

        th {
            font-weight: bold;
            background-color: #eaeaea;
        }

        .small-text {
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Gst Bills – All Parties Report</h2>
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
                <th>Full Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Account Holder</th>
                <th>Acc. No</th>
                <th>Bank</th>
                <th>IFSC</th>
                <th>Branch</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($parties as $value)
                <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->parties_type_name }}</td>
                    <td>{{ $value->full_name }}</td>
                    <td>{{ $value->phone_no }}</td>
                    <td>{{ $value->address }}</td>
                    <td>{{ $value->account_holder_name }}</td>
                    <td>{{ $value->account_no }}</td>
                    <td>{{ $value->bank_name }}</td>
                    <td>{{ $value->ifsc_code }}</td>
                    <td>{{ $value->branch_address }}</td>
                    <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d-m-Y h:i A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($value->updated_at)->format('d-m-Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
