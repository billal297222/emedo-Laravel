<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PDF Summary</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1a1a1a;
            margin: 25px;
        }
        h1 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #222;
            text-align: center;
            letter-spacing: 0.5px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dcdcdc;
            padding: 8px 12px;
            font-size: 13px;
            vertical-align: top;
        }
        th {
            background-color: #f5f5f7;
            text-align: left;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }
        tr:hover {
            background-color: #f1f4ff;
        }
        p {
            font-size: 12px;
            text-align: right;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>📄 PDF Summary</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 18%;">Date</th>
                <th style="width: 25%;">Title</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pdfs as $pdf)
                <tr>
                    <td>{{ \Carbon\Carbon::parse(optional($pdf->date)->date_value)->format('d/m/Y') ?? 'N/A' }}</td>
                    <td>{{ $pdf->title }}</td>
                    <td>{{ $pdf->short_desc }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
</body>
</html>
