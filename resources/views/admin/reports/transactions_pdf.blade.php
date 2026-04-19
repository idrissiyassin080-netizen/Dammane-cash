<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daman Link - Transactions Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #3b82f6; pb-4; }
        .footer { text-align: center; font-size: 10px; color: #777; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #3b82f6; color: white; text-align: left; padding: 12px; font-size: 13px; }
        td { border-bottom: 1px solid #eee; padding: 10px; font-size: 12px; }
        .status-success { color: #10b981; font-weight: bold; }
        .amount { font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; color: #1e293b;">Daman Link</h1>
        <p style="margin:5px 0;">Financial Transactions Report</p>
        <small>Generated on: {{ now()->format('M d, Y H:i A') }}</small>
    </div>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Recipient/User</th>
                <th>Type</th>
                <th>Date</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td style="font-family: monospace;">{{ $transaction->reference }}</td>
                <td>{{ $transaction->user->name ?? 'N/A' }}</td>
                <td><span style="text-transform: uppercase;">{{ $transaction->type }}</span></td>
                <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
                <td class="amount">{{ number_format($transaction->amount, 2) }} MAD</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} Daman Link - Professional Banking System Project</p>
    </div>
</body>
</html>