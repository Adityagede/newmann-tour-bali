<?php

$commonsCredit = static fn (string $file, string $author, string $license): array => [
    'source' => 'https://commons.wikimedia.org/wiki/File:'.rawurlencode($file),
    'author' => $author,
    'license' => $license,
];

return [
    'regions' => ['all', 'south-bali', 'central-bali', 'north-bali', 'east-bali', 'island'],

    'places' => [
        'ubud' => [
            'name' => 'Ubud',
            'region' => 'central-bali',
            'hero' => ['attraction' => 'tegallalang', 'position' => 'center 55%'],
            'areas' => ['ubud', 'ubud area'],
            'tour_slugs' => ['ubud-rice-terrace-waterfall-art-village-tour'],
            'attractions' => [
                // Jack Merridew, CC0: https://commons.wikimedia.org/wiki/File:Macaques_in_Ubud_Monkey_Forest-mother_and_child.jpeg
                'monkey-forest' => ['image' => 'images/destinations/monkey-forest.jpg'],
                'tegallalang' => [
                    'image' => 'images/destinations/tegallalang.jpg',
                    'credit' => $commonsCredit('Tegallalang_Rice_Terraces_Bali.jpg', 'Philip Nalangan', 'by/4.0'),
                ],
                'campuhan' => [
                    'image' => 'images/destinations/campuhan.jpg',
                    'credit' => $commonsCredit('Campuhan_Ridge_Walk,_Ubud,_Bali_(15003876558).jpg', 'Fabio Achilli', 'by/2.0'),
                ],
            ],
        ],
        'uluwatu' => [
            'name' => 'Uluwatu',
            'region' => 'south-bali',
            'card_position' => '38% center',
            'hero' => [
                'image' => 'images/destinations/uluwatu-sunset.jpg',
                'position' => 'center 53%',
                'mobile_position' => '68% 53%',
                'credit' => $commonsCredit('Sunset_at_Uluwatu_Temple.jpg', 'Bruce Cowan', 'by-sa/4.0'),
            ],
            'areas' => ['uluwatu', 'uluwatu area'],
            'tour_slugs' => ['uluwatu-temple-melasti-beach-sunset-trip'],
            'attractions' => [
                // CIA World Factbook photograph, public domain.
                'uluwatu-temple' => ['image' => 'images/destinations/uluwatu-temple.jpg'],
                'melasti' => [
                    'image' => 'images/destinations/melasti.jpg',
                    'credit' => $commonsCredit('Pantai_Melasti_Bali_Indonesia.jpg', 'Rhani Lilianti Kata', 'by/4.0'),
                ],
            ],
        ],
        'kintamani' => [
            'name' => 'Kintamani',
            'region' => 'central-bali',
            'card_position' => '32% center',
            'hero' => ['attraction' => 'batur', 'position' => 'center 57%'],
            'areas' => ['kintamani', 'kintamani area', 'mount batur'],
            'tour_slugs' => ['kintamani-volcano-coffee-plantation-temple-tour'],
            'attractions' => [
                'batur' => [
                    'image' => 'images/destinations/mount-batur.jpg',
                    'credit' => $commonsCredit('Mount_Batur_and_Lake_Batur.jpg', 'Jos Dielis', 'by/2.0'),
                ],
                'highland-cafes' => [
                    'image' => 'images/destinations/kintamani-cafe-view.jpg',
                    'credit' => $commonsCredit('Lakeview_Restaurant_Kintamani_-_panoramio_(1).jpg', '::::=UT=::::', 'by-sa/3.0'),
                ],
            ],
        ],
        'nusa-penida' => [
            'name' => 'Nusa Penida',
            'region' => 'island',
            'hero' => ['attraction' => 'kelingking', 'position' => 'center 48%'],
            'areas' => ['nusa penida', 'nusa penida island'],
            'tour_slugs' => [],
            'attractions' => [
                'kelingking' => [
                    'image' => 'images/destinations/kelingking.jpg',
                    'credit' => $commonsCredit('Kelingking_Beach,_Nusa_Penida.jpg', 'Shrigusti', 'by-sa/4.0'),
                ],
                'broken-beach' => [
                    'image' => 'images/destinations/broken-beach.jpg',
                    'credit' => $commonsCredit('Broken_Beach_Nusa_Penida.jpg', 'I Ketut Arnaya', 'by-sa/4.0'),
                ],
            ],
        ],
        'lovina' => [
            'name' => 'Lovina',
            'region' => 'north-bali',
            'card_position' => 'center 59%',
            'hero' => ['attraction' => 'lovina-beach', 'position' => 'center 59%'],
            'areas' => ['lovina', 'lovina beach'],
            'tour_slugs' => [],
            'attractions' => [
                // Tisa0603, CC0: https://commons.wikimedia.org/wiki/File:Pantai_Lovina.jpg
                'lovina-beach' => ['image' => 'images/destination-lovina.jpg'],
                'banjar' => [
                    'image' => 'images/destinations/banjar.jpg',
                    'credit' => $commonsCredit('Air_panjar.jpg', 'Johnycanal (Wikivoyage)', 'by-sa/4.0'),
                ],
            ],
        ],
        'karangasem' => [
            'name' => 'Karangasem',
            'region' => 'east-bali',
            'hero' => ['attraction' => 'tirta-gangga', 'position' => 'center 48%'],
            'areas' => ['karangasem', 'karangasem area', 'east bali', 'lempuyang', 'tirta gangga'],
            'tour_slugs' => [],
            'attractions' => [
                // Azeusss, CC0: https://commons.wikimedia.org/wiki/File:Gates_of_Heaven,_Lempuyang_Temple,_Bali.jpg
                'lempuyang' => ['image' => 'images/destinations/lempuyang.jpg', 'position' => 'center 40%'],
                'tirta-gangga' => [
                    'image' => 'images/destinations/tirta-gangga.jpg',
                    'credit' => $commonsCredit('Tirta_Gangga.jpg', 'S A B R I N A B A L I', 'by-sa/4.0'),
                ],
            ],
        ],
    ],
];
