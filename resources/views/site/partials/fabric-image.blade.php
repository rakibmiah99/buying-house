@php
    $bhFabricMap = [
        'knit' => 'knit',
        'woven' => 'woven-apparel',
        'denim' => 'denim',
        'jean' => 'denim',
        'home textile' => 'home-textile',
        'bedding' => 'home-textile',
        'linen' => 'home-textile',
        'footwear' => 'footwear-leather',
        'leather' => 'footwear-leather',
        'shoe' => 'footwear-leather',
        'bag' => 'bags-accessories',
        'accessor' => 'bags-accessories',
        'ppe' => 'ppe-nonwoven',
        'protective' => 'ppe-nonwoven',
    ];

    $bhFabricKey = 'woven-apparel';
    $bhNameLower = strtolower($name ?? '');

    foreach ($bhFabricMap as $bhNeedle => $bhFile) {
        if (str_contains($bhNameLower, $bhNeedle)) {
            $bhFabricKey = $bhFile;
            break;
        }
    }
@endphp
<img src="{{ asset('site/images/products/' . $bhFabricKey . '.jpg') }}" alt="{{ $name }}">
