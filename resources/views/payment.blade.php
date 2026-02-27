<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - iuparfum</title>
    
    <script type="text/javascript"
        src="https://app.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; margin: 0; }
        .card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 15px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 90%; }
        h2 { color: #432356; margin-top: 0; }
        .order-info { color: #666; margin-bottom: 1.5rem; }
        .price { font-size: 1.5rem; color: #333; font-weight: bold; margin-bottom: 2rem; display: block; }
        #pay-button { background: #432356; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; transition: background 0.3s; }
        #pay-button:hover { background: #5d327a; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Selesaikan Pembayaran</h2>
        <div class="order-info">
            <p>Order ID: <strong>{{ $order->order_number }}</strong></p>
        </div>
        <span class="price">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
        <button id="pay-button">Bayar Sekarang</button>
    </div>

    <script type="text/javascript">
        // Menggunakan DOMContentLoaded agar JS berjalan setelah tombol muncul
        document.addEventListener('DOMContentLoaded', function () {
            var payButton = document.getElementById('pay-button');
            
            payButton.onclick = function() {
                var token = '{{ $snapToken }}';
                
                if(!token) {
                    alert('Token pembayaran tidak ditemukan. Silakan checkout ulang.');
                    return;
                }

                // Memastikan window.snap menggunakan script yang benar
                window.snap.pay(token, {
                    onSuccess: function(result) { 
                        window.location.href = "{{ route('account.orders') }}?status=success"; 
                    },
                    onPending: function(result) { 
                        window.location.href = "{{ route('account.orders') }}?status=pending"; 
                    },
                    onError: function(result) { 
                        alert("Pembayaran Gagal! Silakan coba lagi."); 
                    },
                    onClose: function() { 
                        console.log('User menekan tombol close tanpa menyelesaikan pembayaran');
                    }
                });
            };
        });
    </script>
</body>
</html>
