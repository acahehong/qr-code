<!DOCTYPE html>
<html>
<head>

    <title>QR Generator</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background: #f4f4f4;
        }

        .header {
            background: #111;
            color: white;
            padding: 15px;
        }

        .visit {
            background: limegreen;
            color: white;
            text-align: center;
            padding: 8px;
            font-weight: bold;
        }

        .main-box {
            background: white;
            border: 3px solid green;
            border-radius: 15px;
            padding: 30px;
            margin-top: 20px;
        }

        .form-box,
        .qr-box {
            border: 2px solid #4a6fa5;
            border-radius: 15px;
            padding: 30px;
            background: white;
        }

        #reader {
            width: 100%;
            max-width: 400px;
            margin: auto;
        }

    </style>

</head>
<body>

<div class="header d-flex justify-content-between">

    <h3>QR Generator</h3>

    <div>
        {{ now()->format('h:i:s A') }}
    </div>

</div>

<div class="visit">
    This Page is Visited 18 Times
</div>

<div class="container">

    <div class="main-box">

        <div class="d-flex justify-content-between align-items-center mb-5">

            <h1>Quick Response (QR) Code Generator</h1>

            <a href="{{ route('history.qr') }}" class="btn btn-dark">
                Riwayat QR
            </a>

        </div>

        <div class="row">

            <!-- FORM -->
            <div class="col-md-5">

                <div class="form-box">

                    <h3 class="text-center mb-4">Please Fill-out All Fields</h3>

                    <form action="{{ route('generate.qr') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="message" class="form-control" required></textarea>
                        </div>

                        <button class="btn btn-primary w-100">
                            Submit Query
                        </button>

                    </form>

                </div>

            </div>

            <div class="col-md-2 d-flex align-items-center justify-content-center">
                <h4>Barcode Generation</h4>
            </div>

            <!-- QR RESULT -->
            <div class="col-md-5">

                <div class="qr-box text-center">

                    <h2>QR Code Result</h2>

                    @if(isset($qrImage))

                        <div class="mt-4 mb-3">
                            <img src="data:image/png;base64,{{ $qrImage }}" class="img-fluid">
                        </div>

                        <!-- DOWNLOAD -->
                        <form action="{{ route('download.qr') }}" method="POST">
                            @csrf
                            <input type="hidden" name="qr_data" value="{{ $qrData }}">
                            <button class="btn btn-success">
                                Download QR PNG
                            </button>
                        </form>

                    @else

                        <div class="mt-5 text-muted">
                            QR Code Akan Tampil Di Sini
                        </div>

                    @endif

                </div>

            </div>

        </div>

        <hr class="my-5">

        <!-- PAYMENT SECTION -->
        <div id="app" class="text-center">

            <h3>Upgrade Premium QR</h3>

            <button class="btn btn-warning mt-3" @click="pay">
                💰 Bayar Premium (Rp 10.000)
            </button>

        </div>

        <hr class="my-5">

        <!-- SCANNER (FIXED MANUAL START) -->
        <h2 class="mb-3">Scan QR Dari Kamera</h2>

        <button class="btn btn-primary mb-3" onclick="startScanner()">
            🎥 Mulai Scan Kamera
        </button>

        <div id="reader"></div>

        <div id="result" class="alert alert-success mt-3">
            Hasil scan akan muncul di sini
        </div>

    </div>

</div>

<!-- SCANNER -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
let scanner = null;

function startScanner() {

    if (scanner) {
        scanner.clear();
    }

    scanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: 250
        },
        false
    );

    scanner.render(function(decodedText) {
        document.getElementById('result').innerHTML =
            'Hasil Scan: ' + decodedText;
    });
}
</script>

<!-- VUE + MIDTRANS -->
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="CLIENT_KEY_KAMU"></script>

<script>

const app = Vue.createApp({
    methods: {
        pay() {

            const email = document.querySelector('input[name=email]').value;

            if (!email) {
                alert("Isi email dulu!");
                return;
            }

            fetch('/pay', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email })
            })
            .then(res => res.json())
            .then(data => {
                snap.pay(data.token);
            });

        }
    }
});

app.mount('#app');

</script>

</body>
</html>