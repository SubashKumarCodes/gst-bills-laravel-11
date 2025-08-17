<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Single Parties PDF</title>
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
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Gst Bills Single Parties Report</h2>
        <p>Prepared by: SK Developer</p>
        <p class="date">Date: {{ $date }}</p>
    </div>

    <p class="info-text">
        I am a professional web developer (Core PHP, Laravel, CodeIgniter, MySQL, API etc.) with 7+ years of experience.  
        If you need any website-related work or consultation, feel free to contact.
    </p>

    <table>
        <tr>
            <th>ID</th>
            <td>{{ $singleParties->id }}</td>
        </tr>
        <tr>
            <th>Parties Type Name</th>
            <td>{{ $singleParties->parties_type_name }}</td>
        </tr>
        <tr>
            <th>Full Name</th>
            <td>{{ $singleParties->full_name }}</td>
        </tr>
        <tr>
            <th>Phone Number</th>
            <td>{{ $singleParties->phone_no }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $singleParties->address }}</td>
        </tr>
        <tr>
            <th>Account Holder Name</th>
            <td>{{ $singleParties->account_holder_name }}</td>
        </tr>
        <tr>
            <th>Account Number</th>
            <td>{{ $singleParties->account_no }}</td>
        </tr>
        <tr>
            <th>Bank Name</th>
            <td>{{ $singleParties->bank_name }}</td>
        </tr>
        <tr>
            <th>Ifsc Code</th>
            <td>{{ $singleParties->ifsc_code }}</td>
        </tr>
        <tr>
            <th>Branch Address</th>
            <td>{{ $singleParties->branch_address }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ \Carbon\Carbon::parse($singleParties->created_at)->format('d-m-Y h:i A') }}</td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td>{{ \Carbon\Carbon::parse($singleParties->updated_at)->format('d-m-Y h:i A') }}</td>
        </tr>
    </table>

</body>
</html>
