<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .container { padding: 30px; }
        .header { text-align: center; border-bottom: 2px solid #1e1b4b; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: bold; color: #1e1b4b; }
        .logo span { color: #fbbf24; }
        .receipt-title { font-size: 20px; text-transform: uppercase; margin-top: 10px; color: #4b5563; }
        .details-table { w-full border-collapse; margin-top: 20px; }
        .row { border-bottom: 1px solid #f3f4f6; padding: 12px 0; display: block; }
        .label { font-weight: bold; color: #4b5563; width: 150px; display: inline-block; }
        .amount-box { margin-top: 40px; padding: 20px; background: #f9fafb; text-align: center; border-radius: 10px; }
        .amount { font-size: 32px; font-weight: bold; color: #1e1b4b; }
        .footer { margin-top: 60px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Damane<span>Cash</span></div>
            <div class="receipt-title">Reçu de Dépôt en Espèces</div>
        </div>

        <div class="content">
            <div class="row">
                <span class="label">N° Transaction:</span> 
                <span>{{ $transaction->reference }}</span>
            </div>
            <div class="row">
                <span class="label">Date & Heure:</span> 
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="row">
                <span class="label">Client:</span> 
                <span>{{ $transaction->receiver->name ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Téléphone:</span> 
                <span>{{ $transaction->receiver->phone ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Agent:</span> 
                <span>{{ $transaction->sender->name ?? 'Admin' }}</span>
            </div>

            <div class="amount-box">
                <div style="font-size: 14px; color: #6b7280; margin-bottom: 5px;">Montant Déposé</div>
                <div class="amount">{{ number_format($transaction->amount, 2) }} MAD</div>
            </div>
        </div>

        <div class="footer">
            Merci de votre confiance en Damane Cash. <br>
            Ce document est généré informatiquement et ne nécessite pas de signature.
        </div>
    </div>
</body>
</html>