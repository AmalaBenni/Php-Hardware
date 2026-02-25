<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $po->po_number }}</title>
    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color:#111;
            margin: 0;
            padding: 0;
        }

        .wrap { padding: 20px; }

        /* Header */
        .header{
            background: #0B6E4F; /* green */
            color: #fff;
            padding: 16px 20px;
        }
        .header h2{ margin:0; font-size: 20px; letter-spacing: .5px; }
        .header small{ opacity:.95; }

        .row { width:100%; }
        .col { display:inline-block; vertical-align: top; }
        .col-6{ width: 49%; }
        .right{ text-align:right; }

        .badge{
            display:inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            background:#111; /* black */
            color:#fff;
            font-size: 10px;
            font-weight:700;
            text-transform: uppercase;
            letter-spacing:.4px;
        }

        .muted{ color:#555; }
        .bold{ font-weight:700; }

        /* Cards */
        .card{
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 12px;
            background: #fff;
        }
        .card h4{
            margin: 0 0 8px 0;
            font-size: 13px;
            color:#0B6E4F;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        /* Section title */
        .section-title{
            margin-top: 18px;
            font-weight: 700;
            color:#111;
            border-left: 4px solid #0B6E4F;
            padding-left: 10px;
            font-size: 13px;
        }

        /* Table */
        table{
            width:100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td{
            border:1px solid #e5e5e5;
            padding: 8px;
        }
        th{
            background:#111; /* black */
            color:#fff;
            font-weight:700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        td{ background:#fff; }

        .text-center{ text-align:center; }
        .text-right{ text-align:right; }

        /* Totals */
        .totals{
            margin-top: 14px;
            width: 100%;
        }
        .totals td{
            border:none !important;
            padding: 4px 0;
        }
        .line{
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }

        .footer{
            margin-top: 22px;
            font-size: 10px;
            color:#666;
            border-top: 1px solid #e5e5e5;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="row">
            <div class="col col-6">
                <h2>PURCHASE ORDER</h2>
                <small>Generated from WorkDo</small>
            </div>

            <!-- <div class="col col-6 right">
                <div class="badge">{{ $po->status }}</div>
            </div> -->
        </div>
    </div>

    <div class="wrap">

        {{-- META --}}
        <div class="row" style="margin-top:6px;">
            <div class="col col-6">
                <p><span class="muted">PO No:</span> <span class="bold">{{ $po->po_number }}</span></p>
                <p><span class="muted">Date:</span> {{ optional($po->created_at)->format('d-m-Y') }}</p>
            </div>
            <div class="col col-6 right">
                <p><span class="muted">Total:</span> <span class="bold">{{ number_format($po->total, 2) }}</span></p>
            </div>
        </div>

        {{-- Vendor / Company --}}
        <div class="row" style="margin-top:14px;">
            <div class="col col-6">
                <div class="card">
                    <h4>Vendor Details</h4>
                    <p class="bold">{{ $vendor->name ?? '-' }}</p>
                    <p>{{ $vendor->email ?? '-' }}</p>
                </div>
            </div>

            <div class="col col-6">
                <div class="card">
                    <h4>Company Details</h4>
                    <p class="bold">{{ $company->name ?? '-' }}</p>
                    <p>{{ $company->email ?? '-' }} | {{ $company->mobile_no ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="section-title">Items</div>

        <table>
            <thead>
                <tr>
                    <th style="width:50%;">Product</th>
                    <th style="width:10%;" class="text-center">Qty</th>
                    <th style="width:20%;" class="text-right">Price</th>
                    <th style="width:20%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($po->items as $item)
                    <tr>
                        <td>{{ $productsMap[$item->product_id] ?? ('#'.$item->product_id) }}</td>
                        <td class="text-center">{{ number_format($item->quantity, 2) }}</td>
                        <td class="text-right">{{ number_format($item->price, 2) }}</td>
                        <td class="text-right">{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="row" style="margin-top:10px;">
            <div class="col col-6"></div>
            <div class="col col-6">
                <table class="totals">
                    <tr>
                        <td class="text-right bold line">Grand Total:</td>
                        <td class="text-right bold line" style="width:160px;">{{ number_format($po->total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Notes --}}
        @if(!empty($po->notes))
            <div class="section-title">Notes</div>
            <div class="card" style="margin-top:10px;">
                <p class="muted" style="margin:0;">{{ $po->notes }}</p>
            </div>
        @endif

        <div class="footer">
            This Purchase Order is system generated. Signature not required.
        </div>

    </div>
</body>
</html>
