<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>{{ $titre }}</title>
<style>
    body {
        font-family: 'DejaVu Sans', sans-serif;
        margin: 0;
        padding: 0;
        color: #1a1a2e;
    }
    .page-couverture {
        height: 100vh;
        background-color: #1a1a2e;
        color: #ffffff;
        text-align: center;
        padding-top: 280px;
        box-sizing: border-box;
    }
    .page-couverture h1 {
        font-size: 32px;
        margin: 0;
    }
    .page-couverture p {
        font-size: 14px;
        color: #cccccc;
        margin-top: 12px;
    }
    .page-produit {
        page-break-before: always;
        padding: 60px 50px;
        text-align: center;
    }
    .produit-image img {
        width: 280px;
        height: 280px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 24px;
    }
    .produit-nom {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .produit-accroche {
        font-size: 14px;
        color: #666666;
        margin-bottom: 16px;
        font-style: italic;
    }
    .produit-prix {
        font-size: 22px;
        font-weight: bold;
        color: #d62828;
    }
    .produit-description {
        font-size: 13px;
        color: #444444;
        margin-top: 16px;
        line-height: 1.6;
    }
</style>
</head>
<body>

{{-- Page de couverture --}}
<div class="page-couverture">
    <h1>{{ $titre }}</h1>
    <p>{{ now()->format('d/m/Y') }}</p>
</div>

{{-- Une page par produit --}}
@foreach ($produits as $produit)
<div class="page-produit">
    @if (!empty($produit['image_path']) && file_exists($produit['image_path']))
    <div class="produit-image">
        <img src="file:///{{ str_replace('\\', '/', $produit['image_path']) }}" alt="{{ $produit['nom'] }}">
    </div>
    @endif
    <div class="produit-nom">{{ $produit['nom'] }}</div>
    @if (!empty($produit['accroche']))
        <div class="produit-accroche">{{ $produit['accroche'] }}</div>
    @endif
    <div class="produit-prix">{{ number_format($produit['prix'], 2) }} TND</div>
    @if (!empty($produit['description']))
        <div class="produit-description">{{ $produit['description'] }}</div>
    @endif
</div>
@endforeach

</body>
</html>