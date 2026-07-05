<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $invoice->invoice_number ?? '#'.str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; margin: 0; padding: 24px 40px; color: #111827; font-size: 13px; }
        .header { text-align: center; min-height: 90px; }
        .logo { max-height: 86px; }
        .date { text-align: right; margin: 10px 0 28px; }
        .title { display: inline-block; border: 1px solid #111; background: #e5e7eb; padding: 7px 24px; font-weight: bold; }
        .center { text-align: center; }
        .client { margin: 28px 0; line-height: 1.8; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: center; }
        th { background: #64748b; color: white; }
        .left { text-align: left; }
        .total td { font-weight: bold; }
        .words { margin: 28px 0 70px; line-height: 1.7; }
        .footer { border-top: 1px solid #111; padding-top: 10px; font-size: 10px; line-height: 1.7; }
    </style>
</head>
<body>
    <div class="header">
        @if ($invoice->company?->logo)
            <img src="{{ storage_path('app/public/'.$invoice->company->logo) }}" class="logo" alt="Logo">
        @endif
    </div>
    <div class="date">Date : {{ $invoice->invoice_date?->format('d / m / Y') ?? now()->format('d / m / Y') }}</div>
    <div class="center"><span class="title">Facture N {{ $invoice->invoice_number ?? str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</span></div>
    <div class="client">
        <strong>Client :</strong> {{ $invoice->client?->name }}<br>
        <strong>ICE :</strong> {{ $invoice->client?->ice ?? '' }}
    </div>
    <table>
        <thead><tr><th style="width: 45%">Designation</th><th>Nbr de jours</th><th>Prix par jour</th><th>Total</th></tr></thead>
        <tbody>
        @forelse ($invoice->items as $item)
            <tr>
                <td class="left">{{ $item->designation }}</td>
                <td>{{ $item->days }}</td>
                <td>{{ number_format($item->unit_price, 2, ',', ' ') }}</td>
                <td>{{ number_format($item->total, 2, ',', ' ') }}</td>
            </tr>
        @empty
            <tr><td class="left">{{ $invoice->notes ?: 'Service' }}</td><td>1</td><td>{{ number_format($invoice->amount, 2, ',', ' ') }}</td><td>{{ number_format($invoice->amount, 2, ',', ' ') }}</td></tr>
        @endforelse
        @for ($i = $invoice->items->count(); $i < 6; $i++)
            <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
        @endfor
        </tbody>
    </table>
    <table class="total" style="margin-top: 18px">
        <tr>
            <td style="width: 55%">Montant en dirhams exonere de la TVA</td>
            <td>Total Net a payer</td>
            <td style="text-align: right">{{ number_format($invoice->amount, 2, ',', ' ') }}</td>
        </tr>
    </table>
    <div class="words">
        ARRETE LA PRESENTE FACTURE A LA SOMME DE :<br>
        <strong>#{{ class_exists(NumberFormatter::class) ? (new NumberFormatter('fr', NumberFormatter::SPELLOUT))->format((float) $invoice->amount) : number_format($invoice->amount, 2, ',', ' ') }} Dirhams#</strong>
    </div>
    <div class="footer">
        <p>Art 91 - II - 1 du Code General des Impots.</p>
        @if ($invoice->company)
            <p>
                <strong>{{ $invoice->company->type?->value === 'company' ? 'Entreprise' : 'Auto Entrepreneur' }} :</strong> {{ $invoice->company->name }}
                @if($invoice->company->cnie) | <strong>CNIE :</strong> {{ $invoice->company->cnie }} @endif
                @if($invoice->company->ice) | <strong>ICE :</strong> {{ $invoice->company->ice }} @endif
                @if($invoice->company->if) | <strong>IF :</strong> {{ $invoice->company->if }} @endif
                @if($invoice->company->patente) | <strong>Taxe professionnelle N :</strong> {{ $invoice->company->patente }} @endif
                @if($invoice->company->rc) | <strong>RC :</strong> {{ $invoice->company->rc }} @endif
            </p>
            <p>
                @if($invoice->company->address)<strong>Adresse :</strong> {{ $invoice->company->address }} @endif
                @if($invoice->company->phone) | <strong>TEL :</strong> {{ $invoice->company->phone }} @endif
                @if($invoice->company->email) | <strong>Mail :</strong> {{ $invoice->company->email }} @endif
            </p>
        @endif
    </div>
</body>
</html>
