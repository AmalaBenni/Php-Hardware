<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_no }}</title>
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
        .header h2{ margin: 0; font-size: 20px; letter-spacing: .5px; }
        .header small{ opacity: .95; }

        .row { width:100%; }
        .col { display:inline-block; vertical-align: top; }
        .col-6{ width: 49%; }

        .right{ text-align:right; }

        /* Labels */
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

        /* Totals box */
        .totals{
            margin-top: 14px;
            width: 100%;
        }
        .totals td{
            border:none !important;
            padding: 4px 0;
        }
        .totals .line{
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }

        .badge{
            display:inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            background:#0B6E4F;
            color:#fff;
            font-size: 10px;
            font-weight:700;
            text-transform: uppercase;
            letter-spacing:.4px;
        }

        .meta p{ margin: 2px 0; }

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

    {{-- HEADER BAR --}}
    <div class="header">
        <div class="row">
            <div class="col col-6">
                <h2>INVOICE</h2>
                <small>Professional Tax Invoice</small>
            </div>
            <div class="col col-6 right">
                <div class="badge">{{ $invoice->gst_type }}</div>
            </div>
        </div>
    </div>

    <div class="wrap">

        {{-- META --}}
        <div class="row meta">
            <div class="col col-6">
                <p><span class="muted">Invoice No:</span> <span class="bold">{{ $invoice->invoice_no }}</span></p>
                <p><span class="muted">Invoice Date:</span> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</p>
                <p><span class="muted">GST %:</span> {{ number_format($invoice->gst_percent,2) }}%</p>
            </div>
            <div class="col col-6 right">
                <p><span class="muted">PO Ref:</span> <span class="bold">{{ $invoice->purchaseOrder->po_number ?? '-' }}
</span></p>
            </div>
        </div>

        {{-- SELLER / BUYER --}}
        <div class="row" style="margin-top:14px;">
            <div class="col col-6">
                <div class="card">
                    <h4>Seller (Vendor)</h4>
                    <p class="bold">{{ $vendor->name ?? '-' }}</p>
                    <p>{{ $vendor->email ?? '-' }} | {{ $vendor->contact ?? '-' }}</p>
                    <p style="margin-top:8px;">
                        <span class="muted bold">Address:</span><br>
                        {{ $vendor->billing_address ?? '-' }}<br>
                        {{ $vendor->billing_city ?? '-' }}, {{ $vendor->billing_state ?? '-' }} - {{ $vendor->billing_zip ?? '-' }}<br>
                        {{ $vendor->billing_country ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="col col-6">
                <div class="card">
                    <h4>Buyer (Company)</h4>
                    <p class="bold">{{ $company->name ?? '-' }}</p>
                    <p>{{ $company->email ?? '-' }} | {{ $company->mobile_no ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- ITEMS --}}
        <div class="section-title">Items</div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Rate</th>
                    <th class="text-right">Taxable</th>
                    <th class="text-right">GST</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $it)
                    @php
                        $gstAmount = ($invoice->gst_type == 'IGST') ? $it->igst : ($it->cgst + $it->sgst);
                    @endphp
                    <tr>
                        <td>{{ $it->product_name ?? ('Product #'.$it->product_id) }}</td>
                        <td class="text-center">{{ number_format($it->qty, 2) }}</td>
                        <td class="text-right">{{ number_format($it->price, 2) }}</td>
                        <td class="text-right">{{ number_format($it->taxable, 2) }}</td>
                        <td class="text-right">{{ number_format($gstAmount, 2) }}</td>
                        <td class="text-right">{{ number_format($it->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- TOTALS --}}
        <div class="row" style="margin-top:14px;">
            <div class="col col-6"></div>
            <div class="col col-6">
                <table class="totals">
                    <tr>
                        <td class="text-right bold">Subtotal:</td>
                        <td class="text-right" style="width:160px;">{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>

                    @if($invoice->gst_type == 'CGST_SGST')
                        <tr>
                            <td class="text-right bold">CGST:</td>
                            <td class="text-right">{{ number_format($invoice->cgst_total, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-right bold">SGST:</td>
                            <td class="text-right">{{ number_format($invoice->sgst_total, 2) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td class="text-right bold">IGST:</td>
                            <td class="text-right">{{ number_format($invoice->igst_total, 2) }}</td>
                        </tr>
                    @endif

                    <tr>
                        <td class="text-right bold line">Grand Total:</td>
                        <td class="text-right bold line">{{ number_format($invoice->grand_total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            This is a system generated invoice. Authorized Signature: ________________________
        </div>

    </div>
</body>
</html>
