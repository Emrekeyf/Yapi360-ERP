<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | Yapı360 ERP</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f4f6f9;color:#263345}
header{background:#17283e;color:white;padding:22px 35px}
header a{color:white;text-decoration:none;margin-right:20px;display:inline-block;margin-bottom:8px}
header a:hover{text-decoration:underline}
.container{max-width:1450px;margin:25px auto;padding:20px}
.panel,.card{background:white;padding:22px;border-radius:10px;margin-bottom:20px;overflow-x:auto}
.cards,.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
.number{font-size:32px;font-weight:bold}
.btn{display:inline-block;background:#2563eb;color:white;padding:10px 16px;border:0;border-radius:6px;text-decoration:none;cursor:pointer}
.gray{background:#64748b}
input,select,textarea{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px}
label{display:block;font-weight:bold;margin-bottom:8px}
table{width:100%;border-collapse:collapse;margin:20px 0}
th,td{padding:12px;text-align:left;border-bottom:1px solid #e2e8f0}
th{background:#17283e;color:white}
.success{background:#dcfce7;color:#166534;padding:15px;margin:15px 0;border-radius:6px}
.error{background:#fee2e2;color:#991b1b;padding:15px;margin:15px 0;border-radius:6px}
.active{color:#15803d;font-weight:bold}
.passive{color:#dc2626;font-weight:bold}
.filters{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.filters input,.filters select{width:auto;flex:1}
</style>
</head>
<body>
<header>
    <h2>Yapı360 ERP</h2>
    <nav>
        <a href="{{ route('urun.index') }}">Ürünler</a>
        <a href="{{ route('depo.index') }}">Depolar</a>
        <a href="{{ route('cari.index') }}">Cariler</a>
        <a href="{{ route('siparis.index') }}">Siparişler</a>
        <a href="{{ route('irsaliye.index') }}">İrsaliyeler</a>
        <a href="{{ route('fatura.index') }}">Faturalar</a>
        <a href="{{ route('tahsilat.index') }}">Tahsilatlar</a>
        <a href="{{ route('cek.index') }}">Çek Portföyü</a>
        <a href="{{ route('stok.index') }}">Stok Yönetimi</a>
        <a href="{{ route('stok.hareketler') }}">Stok Hareketleri</a>
        <a href="{{ route('excel.index') }}">Excel Yönetimi</a>
    </nav>
</header>

<div class="container">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @yield('content')

</div>
</body>
</html>
