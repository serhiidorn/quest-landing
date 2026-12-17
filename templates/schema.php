<?php

$business = [
    '@type' => 'EntertainmentBusiness',
    '@id' => "{$siteUrl}/#business",
    'name' => $t['name'],
    'url' => $url,
    'image' => "{$siteUrl}/og-{$language}.jpg",
    'telephone' => $phone,
    'email' => $mail,
    'priceRange' => '1200–2400 UAH',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => $language === 'uk' ? 'вул. Сургучна, 5' : '5 Surhuchna Street', 'addressLocality' => $language === 'uk' ? 'Львів' : 'Lviv', 'addressCountry' => 'UA'],
    'openingHoursSpecification' => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '10:00', 'closes' => '22:00'],
    'makesOffer' => array_map(static fn (Archive\Quest $quest): array => [
        '@type' => 'Offer',
        'price' => $quest->price,
        'priceCurrency' => 'UAH',
        'itemOffered' => ['@type' => 'Service', 'name' => $names[$quest->id]['name'], 'description' => $names[$quest->id]['teaser']],
    ], array_values($catalog->all())),
];
$faq = [
    '@type' => 'FAQPage',
    'inLanguage' => $language,
    'mainEntity' => array_map(static fn (array $item): array => [
        '@type' => 'Question',
        'name' => $item[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
    ], $t['faq']['items']),
];
echo json_encode(['@context' => 'https://schema.org', '@graph' => [$business, $faq]], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
