<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture - {{ $bill->reference }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .container { width: 100%; margin: auto; padding: 20px; border: 1px solid #eee; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #1e1b4b; padding-bottom: 10px; }
        .logo { font-size: 24px; font-weight: bold; color: #1e1b4b; } /* لون تطبيقك الداكن */
        .logo span { color: #facc15; } /* اللون الأصفر لـ Cash */
        .bill-info { text-align: right; }
        .details-section { margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th { background: #f8fafc; text-align: left; padding: 12px; border: 1px solid #e2e8f0; }
        table td { padding: 12px; border: 1px solid #e2e8f0; }
        .total-box { margin-top: 20px; text-align: right; font-size: 18px; font-weight: bold; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Damane<span>Cash</span></div>
            <div class="bill-info">
                <strong>Référence:</strong> {{ $bill->reference }}<br>
                <strong>Date:</strong> {{ $bill->created_at->format('d/m/Y') }}<br>
                <strong>Statut:</strong> {{ ucfirst($bill->status) }}
            </div>
        </div>

        <div class="details-section">
            <p><strong>Client:</strong> {{ $bill->user->name }}</p>
            <p><strong>Service:</strong> Paiement de facture - {{ ucfirst($bill->bill_type) }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Quantité / Période</th>
                    <th>Montant HT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Abonnement {{ $bill->bill_type }}</td>
                    <td>Mois de {{ now()->translatedFormat('F Y') }}</td>
                    <td>{{ number_format($bill->amount / 1.2, 2) }} MAD</td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right;"><strong>TVA (20%)</strong></td>
                    <td>{{ number_format($bill->amount - ($bill->amount / 1.2), 2) }} MAD</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            Total à payer: {{ number_format($bill->amount, 2) }} MAD
        </div>

        <div class="footer">
            <p>Merci d'utiliser <strong>Damane Link</strong> pour vos transactions financières.</p>
            <p>Ceci est une facture générée automatiquement par le système.</p>
        </div>
    </div>
</body>
</html>