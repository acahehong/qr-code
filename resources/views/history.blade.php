<!DOCTYPE html>
<html>
<head>

    <title>Riwayat QR</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background: #f4f4f4;
        }

        .card-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        table {
            background: white;
        }

        th, td {
            vertical-align: middle !important;
        }

        img {
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 8px;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card-box">

        <div class="d-flex justify-content-between mb-4">

            <h1>Riwayat QR Code</h1>

            <a href="/" class="btn btn-primary">
                Kembali
            </a>

        </div>

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>QR Code</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

            @forelse($histories as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->subject }}</td>
                    <td>{{ $item->message }}</td>

                    {{-- QR CODE --}}
                    <td>
                        <img src="data:image/png;base64,{{
                            base64_encode(
                                \Endroid\QrCode\Builder\Builder::create()
                                    ->writer(new \Endroid\QrCode\Writer\PngWriter())
                                    ->data($item->qr_data)
                                    ->size(120)
                                    ->build()
                                    ->getString()
                            )
                        }}">
                    </td>

                    {{-- STATUS PAYMENT --}}
                    <td>
                        @if($item->is_paid)
                            <span class="badge bg-success">PREMIUM</span>
                        @else
                            <span class="badge bg-warning text-dark">FREE</span>
                        @endif
                    </td>

                    {{-- TANGGAL --}}
                    <td>
                        {{ $item->created_at->format('d M Y H:i') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Belum Ada Riwayat QR
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>