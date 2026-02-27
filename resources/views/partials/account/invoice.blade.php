<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #ffffff; 
            font-family: Arial, sans-serif; 
            font-size: 13px;
            color: #000;
        }

        /* Header Pink Style */
        .invoice-title-banner {
            background-color: #f8d7da; /* Warna pink sesuai gambar */
            text-align: center;
            padding: 8px;
            font-weight: bold;
            font-size: 16px;
            border-bottom: 1px solid #dee2e6;
            text-transform: uppercase;
        }

        .container-invoice {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .company-info h5 {
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Table Bordered Style */
        .table-invoice {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table-invoice th, .table-invoice td {
            border: 1px solid #000;
            padding: 8px;
        }

        .table-invoice th {
            text-align: center;
            background-color: #ffffff;
        }

        .text-end-custom {
            text-align: right;
        }

        .text-center-custom {
            text-align: center;
        }

        .total-section td {
            font-weight: bold;
        }

        .notes-section {
            margin-top: 30px;
        }

        .notes-section h6 {
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-section {
            margin-top: 50px;
            text-align: left;
        }

        @media print {
            .no-print { display: none !important; }
            .container-invoice { width: 100%; max-width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

<div class="no-print text-center py-3">
    <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak Invoice</button>
</div>

<div class="container-invoice">
    <div class="invoice-title-banner">
        INVOICE TAGIHAN BELANJA
    </div>

    <div class="header-section mt-4">
        <div class="company-info">
            <h5>IU PARFUME</h5>
            <p class="mb-0">Gedung Pusat Niaga, Lt. 5</p>
            <p class="mb-0">Telp: 021-555666</p>
            <p class="mb-0">Email: support@tokoecommerce.com</p>
        </div>
    </div>

    <hr style="border-top: 2px solid #000;">

    <div class="row">
        <div class="col-3">
            <table class="w-100">
                <tr>
                    <td width="40%">Nomor Order:</td>
                    <td><strong>{{ strtoupper($order->order_number) }}</strong></td>
                </tr>
                <tr>
                    <td>Tanggal Pembelian:</td>
                    <td>{{ $order->created_at->format('d F Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="mt-4">
        <p class="mb-1">Kepada Yth,</p>
        <p class="mb-0"><strong>{{ $order->user->name }}</strong></p>
        <p class="mb-0">{{ $order->user->email }}</p>
        <p class="mb-0">Telp: {{ $order->user->phone ?? '-' }}</p>
    </div>

    <div class="mt-4">
    <strong>Rincian Biaya:</strong>
    <table class="table-invoice mt-2">
        <thead>
            <tr>
                <th width="45%">Deskripsi</th>
                <th width="10%">Jumlah</th>
                <th width="20%">Harga</th>
                <th width="25%">Total</th>
            </tr>
        </thead>
        <tbody>
            @php 
                // Hitung subtotal manual dari item (sebelum diskon)
                $calculatedSubtotal = $order->items->sum(function($item) {
                    return $item->price * $item->quantity;
                });
            @endphp

            @foreach($order->items as $item)
            <tr>
                <td>
                    {{ $item->product_name }} 
                    @if($item->size)<br><small class="text-muted">Size: {{ $item->size }}</small>@endif
                </td>
                <td class="text-center-custom">{{ $item->quantity }}</td>
                <td class="text-end-custom">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-end-custom">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            {{-- Baris Subtotal --}}
            <tr class="total-section">
                <td colspan="3" class="text-end-custom">Subtotal:</td>
                <td class="text-end-custom">Rp{{ number_format($calculatedSubtotal, 0, ',', '.') }}</td>
            </tr>

            {{-- Baris Kupon (Hanya muncul jika ada diskon) --}}
            @if($order->discount > 0)
            <tr class="total-section" style="color: #dc3545;">
                <td colspan="3" class="text-end-custom">
                    Diskon Kupon ({{ $order->coupon_code }}):
                </td>
                <td class="text-end-custom">-Rp{{ number_format($order->discount, 0, ',', '.') }}</td>
            </tr>
            @endif

            {{-- Baris Total Akhir --}}
            <tr class="total-section" style="background-color: #f8d7da;">
                <td colspan="3" class="text-end-custom">Total Bayar:</td>
                <td class="text-end-custom">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</div>

    <div class="mt-4">
        <p class="mb-0">Metode Pembayaran: {{ $order->payment_method ?? 'Transfer Bank' }}</p>
        <p class="mb-0 small text-muted">Silahkan tunjukkan invoice ini saat pengambilan barang di toko.</p>
    </div>

    <div class="notes-section">
        <h6>Notes:</h6>
        <ul class="ps-1 mb-0">
            <li>Harga yang tertera adalah harga dalam mata uang rupiah</li>
            <li>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan</li>
            <li>Lakukan konfirmasi kepada petugas jika ada kendala pesanan</li>
        </ul>
    </div>
</div>
</body>
</html>