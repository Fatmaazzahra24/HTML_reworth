param(
  [string]$Root = (Join-Path $PSScriptRoot '..')
)

$Root = [System.IO.Path]::GetFullPath($Root)
$Source = Join-Path $Root 'gallery.html'
$PagesDir = Join-Path $Root 'pages'
$PartialsDir = Join-Path $Root 'partials'
$AssetsJsDir = Join-Path $Root 'assets\js'

New-Item -ItemType Directory -Force -Path $PagesDir | Out-Null
New-Item -ItemType Directory -Force -Path $PartialsDir | Out-Null
New-Item -ItemType Directory -Force -Path $AssetsJsDir | Out-Null

$content = Get-Content $Source -Raw -Encoding UTF8
$matches = [regex]::Matches($content, '(?s)<section id="([^"]+)" class="screen">.*?</section>')

$titleMap = @{
  'welcome' = 'Welcome'
  'login' = 'Login'
  'register' = 'Register'
  'home' = 'Beranda'
  'report' = 'Lapor Sampah'
  'report-history' = 'Riwayat Lapor Sampah'
  'market' = 'Mini Market'
  'product-detail' = 'Detail Produk'
  'wishlist' = 'Wishlist'
  'cart' = 'Keranjang'
  'checkout' = 'Checkout'
  'qris-payment' = 'Upload Bukti Pembayaran'
  'order-history' = 'Riwayat Pesanan'
  'profile' = 'Profil'
  'profile-edit' = 'Edit Profil'
  'address' = 'Alamat Saya'
  'payment-method' = 'Akun Bank'
  'bank-account-detail' = 'Detail Akun Bank'
  'rewards' = 'Tukar Poin Reward'
  'seller-registration' = 'Pengajuan Seller'
  'seller-application' = 'Koneksi Pengajuan Seller'
  'seller-application-detail' = 'Detail Pengajuan Seller'
  'notifications' = 'Notifikasi'
}

$launcherCards = New-Object System.Collections.Generic.List[string]

foreach ($m in $matches) {
  $id = $m.Groups[1].Value
  $section = $m.Value

  Set-Content -Path (Join-Path $PartialsDir "$id.html") -Value $section -Encoding UTF8

  $title = $titleMap[$id]
  if (-not $title) {
    $title = $id
  }

  $pageHtml = @"
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ReWorth / $title</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css">
  <script defer src="../assets/js/app.js"></script>
</head>
<body data-page="$id" data-partial="../partials/$id.html" data-title="ReWorth / $title">
  <main id="page-root" class="page-root">
$section
  </main>
</body>
</html>
"@

  Set-Content -Path (Join-Path $PagesDir "$id.html") -Value $pageHtml -Encoding UTF8

  $launcherCards.Add(@"
      <div class="launcher__card">
        <a href="/pages/$id.html">$title</a>
        <p>$id</p>
      </div>
"@)
}

$launcherCardsHtml = ($launcherCards -join "`n")

$launcher = @"
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ReWorth HTML Launcher</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style>
    .launcher {
      max-width: 1100px;
      margin: 0 auto;
      padding: 32px 16px 56px;
    }
    .launcher__hero {
      border-radius: 32px;
      padding: 28px;
      background: linear-gradient(145deg, rgba(255,255,255,0.08), rgba(10,27,17,0.56));
      border: 1px solid rgba(255,255,255,0.10);
      box-shadow: 0 20px 44px rgba(0,0,0,0.22);
    }
    .launcher__grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
      margin-top: 18px;
    }
    .launcher__card {
      padding: 14px;
      border-radius: 20px;
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.08);
    }
    .launcher__card a {
      font-weight: 700;
      color: #fff;
    }
    .launcher__card p {
      margin: 8px 0 0;
      color: rgba(255,255,255,0.72);
      font-size: 13px;
      line-height: 1.45;
    }
  </style>
</head>
<body>
  <div class="launcher">
    <div class="launcher__hero">
      <h1 class="deck-title">ReWorth HTML Launcher</h1>
      <p class="deck-subtitle">
        Setiap screen mobile sudah dipisah ke file HTML sendiri di folder <code>pages/</code>.
        Klik screen di bawah untuk buka route yang sesuai, atau pakai file ini sebagai pintu masuk hosting.
      </p>
      <div class="launcher__grid">
$launcherCardsHtml
      </div>
    </div>
  </div>
</body>
</html>
"@

Set-Content -Path (Join-Path $Root 'launcher.html') -Value $launcher -Encoding UTF8

Write-Host 'Pages, partials, and launcher generated. app.js is maintained manually.'
