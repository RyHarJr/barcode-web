<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stiker Barcode - {{ $item->product_name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>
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
            justify-content: flex-start;
            min-height: 100vh;
            padding: 2rem;
            color: #0F172A;
        }

        #print-area {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            width: 100%;
            max-width: 1200px;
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
            page-break-inside: avoid;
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

        .barcode-svg {
            max-width: 100%;
            height: auto;
            margin: 0 auto;
        }

        .qrcode-canvas {
            max-width: 100%;
            height: auto;
            display: none;
            margin: 0 auto;
        }

        .controls-container {
            margin-bottom: 30px;
            padding: 20px;
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: 1px solid #E2E8F0;
            text-align: center;
            width: 100%;
            max-width: 600px;
        }

        .toggle-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .btn-toggle {
            background-color: #E2E8F0;
            color: #475569;
            border: 2px solid transparent;
            padding: 8px 16px;
            border-radius: 6px;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-toggle.active {
            background-color: #0B2447;
            color: #FFFFFF;
            border-color: #0B2447;
        }

        .qty-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .qty-input {
            padding: 8px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            width: 80px;
            text-align: center;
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
            width: 100%;
        }

        .btn-back {
            color: #64748B;
            text-decoration: underline;
            font-size: 13px;
            margin-top: 15px;
            display: inline-block;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            #print-area {
                gap: 10px;
                display: block;
            }
            .sticker-card {
                box-shadow: none;
                border: 1px dashed #ccc;
                margin-bottom: 10px;
                float: left;
                margin-right: 10px;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="controls-container no-print">
        <div class="toggle-container">
            <button onclick="setBarcodeType('2d')" id="btn-2d" class="btn-toggle active">Barcode 2D (Garis)</button>
            <button onclick="setBarcodeType('3d')" id="btn-3d" class="btn-toggle">Barcode 3D (QR Code)</button>
        </div>

        <div class="qty-container">
            <label for="print-qty" style="font-weight: 600; font-size: 14px;">Jumlah Stiker:</label>
            <input type="number" id="print-qty" class="qty-input" value="1" min="1" max="100" onchange="generateStickers()">
        </div>

        <button onclick="window.print()" class="btn-print">
            Cetak Stiker Sekarang (Print)
        </button>
        
        <a href="{{ route('items.index') }}" class="btn-back">
            &larr; Kembali ke Daftar Barang
        </a>
    </div>

    <div id="print-area">
        <!-- Template for sticker card -->
        <div class="sticker-card" id="sticker-template" style="display: none;">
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
                <svg class="barcode-svg"></svg>
                <canvas class="qrcode-canvas"></canvas>
            </div>

            <div class="footer">
                <span>LOC: {{ $item->location ? $item->location->name : '-' }}</span>
                <span>STOK: {{ $item->quantity }} UNIT</span>
            </div>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        let currentType = urlParams.get('type') || '2d';

        document.addEventListener('DOMContentLoaded', function() {
            generateStickers();
        });

        function generateStickers() {
            const printArea = document.getElementById('print-area');
            const template = document.getElementById('sticker-template');
            const qty = parseInt(document.getElementById('print-qty').value) || 1;
            
            // Clear existing stickers (except template)
            const existingStickers = printArea.querySelectorAll('.sticker-card:not(#sticker-template)');
            existingStickers.forEach(sticker => sticker.remove());

            // Generate new stickers
            for (let i = 0; i < qty; i++) {
                const newSticker = template.cloneNode(true);
                newSticker.id = '';
                newSticker.style.display = 'block';
                printArea.appendChild(newSticker);
            }

            renderBarcodes();
        }

        function renderBarcodes() {
            // Generate 2D Barcodes
            document.querySelectorAll(".barcode-svg").forEach(function(svg) {
                // Only render if it doesn't already have one, or always re-render
                if(svg.closest('#sticker-template')) return; // Skip template

                JsBarcode(svg, "{{ $item->barcode_value }}", {
                    format: "CODE128",
                    lineColor: "#0F172A",
                    width: 2.2,
                    height: 70,
                    displayValue: true,
                    fontSize: 14,
                    font: "JetBrains Mono"
                });
            });

            // Generate 3D Barcodes
            var qrUrl = "{{ route('scan.search', ['barcode' => $item->barcode_value]) }}";
            document.querySelectorAll(".qrcode-canvas").forEach(function(canvas) {
                if(canvas.closest('#sticker-template')) return; // Skip template

                QRCode.toCanvas(canvas, qrUrl, {
                    width: 180,
                    margin: 2,
                    color: {
                        dark: '#0F172A',
                        light: '#FFFFFF'
                    }
                }, function (error) {
                    if (error) console.error(error);
                });
            });

            setBarcodeType(currentType);
        }

        function setBarcodeType(type) {
            currentType = type;
            const svgs = document.querySelectorAll('.barcode-svg');
            const canvases = document.querySelectorAll('.qrcode-canvas');
            const btn2d = document.getElementById('btn-2d');
            const btn3d = document.getElementById('btn-3d');

            if (type === '2d') {
                svgs.forEach(el => el.style.display = 'block');
                canvases.forEach(el => el.style.display = 'none');
                btn2d.classList.add('active');
                btn3d.classList.remove('active');
            } else {
                svgs.forEach(el => el.style.display = 'none');
                canvases.forEach(el => el.style.display = 'block');
                btn2d.classList.remove('active');
                btn3d.classList.add('active');
            }
        }
    </script>
</body>
</html>
