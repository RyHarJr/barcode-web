<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stiker Barcode - {{ $item->product_name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@400;600;700&display=swap');
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8FAFC;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem;
            color: #0F172A;
        }

        .sticker-card {
            background: #FFFFFF;
            border: 2px solid #0F172A;
            border-radius: 8px;
            padding: 1.5rem;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            text-align: center;
        }

        .header {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #0B2447;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .product-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            line-height: 1.25;
        }

        .sku-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: #64748B;
            margin-bottom: 12px;
        }

        .barcode-container {
            margin: 10px 0;
            width: 100%;
        }

        #barcode-svg {
            max-width: 100%;
            height: auto;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-print {
            background-color: #0B2447;
            color: #FFFFFF;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-back {
            color: #64748B;
            text-decoration: underline;
            font-size: 13px;
            margin-top: 12px;
            display: inline-block;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .sticker-card {
                box-shadow: none;
                border: 1px solid #000;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="sticker-card">
        <div class="header">
            BARCOVENTORY // WAREHOUSE LABEL
        </div>
        <div class="product-name">
            {{ $item->product_name }}
        </div>
        <div class="sku-code">
            SKU: {{ $item->product_id }}
        </div>

        <div class="barcode-container">
            <svg id="barcode-svg"></svg>
        </div>

        <div class="footer">
            <span>LOC: {{ $item->location ? $item->location->name : '-' }}</span>
            <span>STOK: {{ $item->quantity }} UNIT</span>
        </div>
    </div>

    <div class="no-print" style="text-align: center;">
        <button onclick="window.print()" class="btn-print">
            Cetak Stiker Sekarang (Print)
        </button>
        <br>
        <a href="{{ route('items.index') }}" class="btn-back">
            &larr; Kembali ke Daftar Barang
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            JsBarcode("#barcode-svg", "{{ $item->barcode_value }}", {
                format: "CODE128",
                lineColor: "#0F172A",
                width: 2.2,
                height: 70,
                displayValue: true,
                fontSize: 14,
                font: "JetBrains Mono"
            });
        });
    </script>
</body>
</html>
