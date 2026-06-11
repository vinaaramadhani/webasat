<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tiket {{ $ticket->no_tiket }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; margin:0; padding:0; background:#fff }
    .page { width:320px; margin:18px auto; padding:18px; border:6px solid #000; box-sizing:border-box; background:#fff }
    .header { text-align:center; margin-bottom:8px }
    .school { font-size:12px; }
    .address { font-size:10px; color:#333; margin-top:6px }
    .title { font-size:20px; font-weight:800; margin:14px 0 8px }
    .subtitle { font-size:16px; font-weight:700; margin-bottom:8px }
    .meta { font-size:12px; margin:6px 0 }
    .muted { font-size:10px; color:#333 }
    .footer { font-size:9px; margin-top:18px; text-align:center; color:#222 }
  </style>
</head>
<body>
  <div class="page">
    <div class="header">
      <div class="school">SIJA PARKING</div>
      <div class="address">Jl. Raya Karadenan No.7, Karadenan,<br/>Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16111</div>
    </div>

    <div style="text-align:center; margin-top:6px;">
      <div class="title">TIKET PARKIR</div>
      <div class="subtitle">{{ $location->location_name }}</div>
      <div class="subtitle">{{ ucfirst($vehicleType->jenis) }}</div>
    </div>

    <div style="margin-top:12px;">
      <div class="meta"><strong>No Tiket :</strong> {{ $ticket->no_tiket }}</div>
      <div class="meta"><strong>Tanggal :</strong>
        {{ \Carbon\Carbon::parse($ticket->masuk)->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s') }}
      </div>
    </div>

    <div class="footer">
      JANGAN MENINGGALKAN TIKET DAN BARANG BERHARGA DI DALAM KENDARAAN
    </div>
  </div>
</body>
</html>