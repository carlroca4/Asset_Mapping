<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Barcode Labels</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0.15in;
            background: white;
        }

        .toolbar {
            margin-bottom: 12px;
        }

        .sheet {
            display: flex;
            flex-wrap: wrap;
            gap: 0.08in;
            align-items: flex-start;
        }

        .label {
    border: 2px dashed #333;
    box-sizing: border-box;
    overflow: hidden;
    page-break-inside: avoid;
    background: #fff;

    display: flex;
    flex-direction: column;
    align-items: center;      /* center horizontally */
    justify-content: center;  /* center vertically */
    text-align: center;
}

    .header-top {
    font-size: 8px;
    font-weight: bold;
    text-align: center;
    width: 100%;

    border-bottom: 2px solid black; /* 👉 LINE */
    padding-bottom: 2px;
    margin-bottom: 2px;

    display: flex;
    justify-content: center;
    align-items: center;
}

      .header-main {
    width: 100%;
    display: flex;
    justify-content: center;   /* center horizontally */
    align-items: center;       /* center vertically */
    flex-direction: column;    /* stack logo + title */
}

        .logo-box {
            text-align: center;
            font-size: 8px;
            font-weight: bold;
        }

     .asset-title {
    text-align: center;
    font-size: 12px;
    font-weight: bold;
    width: 100%;

    display: flex;
    justify-content: center;
    align-items: center;

    line-height: 1.2;
}

       .barcode-area {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.barcode-wrap {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.barcode-wrap svg {
    display: block;
    margin: 0 auto;
    max-width: 90%;
    height: auto;
}

.code-number {
    text-align: center;
    font-family: monospace;
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: bold;
    margin-top: 2px;
    margin-bottom: 2px;
    width: 100%;
}

        .info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    border-top: 1px solid #222;
    border-bottom: 1px solid #222;
    width: 100%;
}

      .info-cell {
    border-right: 1px solid #222;
    min-height: 28px;
    padding: 2px 3px;
    font-size: 7px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center; /* center text inside box */
    text-align: center;
}

        .info-cell:last-child {
            border-right: none;
        }

        .footer {
    text-align: center;
    font-size: 7px;
    font-weight: bold;
    padding: 2px 0;
    width: 100%;
}

        @media print {
            .toolbar {
                display: none;
            }

            body {
                margin: 0.1in;
            }

            .label {
                page-break-inside: avoid;
            }

            .barcode-wrap svg {
                display: block !important;
                margin: 0 auto !important;
                max-width: 100% !important;
                height: auto !important;
            }
        }
    </style>
</head>
<body>
    @php
        $size = $size ?? request('size', '3x1.5');

        $sizeStyle = match($size) {
            '2x1'   => 'width:2in; height:1.2in;',
            '4x2'   => 'width:4in; height:2in;',
            default => 'width:3in; height:1.5in;',
        };

        $barcodeWidth = match($size) {
            '2x1'   => 1.1,
            '4x2'   => 2.0,
            default => 1.45,
        };

        $barcodeHeight = match($size) {
            '2x1'   => 24,
            '4x2'   => 42,
            default => 30,
        };
    @endphp

    <div class="toolbar">
        <button onclick="window.print()">Print Now</button>
    </div>

    <div class="sheet">
        @foreach($assets as $asset)
            <div class="label" style="{{ $sizeStyle }}">
                <div class="header-top">
                    NATIONAL UNIVERSITY LIPA
                </div>

                <div class="header-main">
                    <div class="logo-box">
                    
                    </div>
                    <div class="asset-title">
                        {{ $asset->asset_name }}
                    </div>
                </div>

                <div class="barcode-area">
                    <div class="barcode-wrap">
                        {!! DNS1D::getBarcodeSVG($asset->barcode_value ?? $asset->asset_code, 'C128', $barcodeWidth, $barcodeHeight, 'black', false) !!}
                    </div>

                    <div class="code-number">
                        {{ $asset->barcode_value ?? $asset->asset_code }}
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-cell">
                        <strong>Department</strong>
                        <span>{{ $asset->department ?? 'N/A' }}</span>
                    </div>

                    <div class="info-cell">
                        <strong>Equipment Type</strong>
                        <span>{{ $asset->category ?? 'N/A' }}</span>
                    </div>

                    <div class="info-cell">
                        <strong>Date</strong>
                        <span>{{ $asset->acquisition_date ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="footer">
                    DO NOT REMOVE THIS TAG
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>