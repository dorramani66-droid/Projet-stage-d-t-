<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>{{ $titre }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, Helvetica, sans-serif;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding: 24px 0;">
<tr>
<td align="center">

<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden;">

    {{-- HEADER --}}
    <tr>
        <td style="background-color:#1a1a2e; padding: 32px 24px; text-align:center;">
            <h1 style="color:#ffffff; font-size:26px; margin:0; font-weight:bold;">
                {{ $titre }}
            </h1>
            <p style="color:#cccccc; font-size:15px; margin:8px 0 0;">
                {{ $sousTitre }}
            </p>
        </td>
    </tr>

    {{-- INTRO --}}
    <tr>
        <td style="padding: 28px 32px 8px;">
            <p style="color:#333333; font-size:15px; line-height:1.6; margin:0;">
                {{ $texteIntro }}
            </p>
        </td>
    </tr>

    {{-- PRODUITS --}}
    <tr>
        <td style="padding: 16px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            @foreach ($produits as $produit)
                <tr>
                    <td style="padding: 12px 8px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #eaeaea; border-radius:8px;">
                            <tr>
                                <td width="120" style="padding: 16px;">
                                    <img src="{{ $produit['image_path'] ?? $produit['image_url'] ?? 'https://via.placeholder.com/120' }}"
                                         alt="{{ $produit['nom'] }}"
                                         width="110"
                                         style="display:block; border-radius:6px; width:110px; height:110px; object-fit:cover;">
                                </td>
                                <td style="padding: 16px 16px 16px 0; vertical-align:top;">
                                    <p style="margin:0 0 4px; font-size:16px; font-weight:bold; color:#1a1a2e;">
                                        {{ $produit['nom'] }}
                                    </p>
                                    <p style="margin:0 0 8px; font-size:13px; color:#666666; line-height:1.4;">
                                        {{ $produit['accroche'] }}
                                    </p>
                                    <p style="margin:0; font-size:17px; font-weight:bold; color:#1a1a2e;">
                                        {{ number_format($produit['prix'], 2) }} TND
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endforeach
            </table>
        </td>
    </tr>

    {{-- CONCLUSION --}}
    <tr>
        <td style="padding: 16px 32px 32px; text-align:center;">
            <p style="color:#333333; font-size:15px; margin: 0 0 20px;">
                {{ $texteConclusion }}
            </p>
            <a href="#" style="background-color:#d62828; color:#ffffff; text-decoration:none; padding: 12px 32px; border-radius:6px; font-size:15px; font-weight:bold; display:inline-block;">
                Découvrir la boutique
            </a>
        </td>
    </tr>

    {{-- FOOTER --}}
    <tr>
        <td style="background-color:#1a1a2e; padding: 20px 24px; text-align:center;">
            <p style="color:#888888; font-size:12px; margin:0;">
                © {{ date('Y') }} Votre Boutique
            </p>
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>