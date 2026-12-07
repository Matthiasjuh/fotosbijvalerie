<?php

/*
| Teksten die Valerie zelf kan aanpassen via Beheer > Teksten.
| 'defaults' is de begintekst; zodra ze iets opslaat wint de database.
*/

return [
    'admin_email' => env('ADMIN_EMAIL', 'valerie@fotosbijvalerie.nl'),
    'admin_password' => env('ADMIN_PASSWORD'),

    'categories' => ['Love', 'Zwangerschap', 'Newborn', 'Gezin', 'Bruiloft'],

    'groups' => [
        'Bovenaan de homepage' => [
            'hero_kicker' => ['Kleine tekst in handschrift', 'line'],
            'hero_title' => ['Grote titel', 'line'],
            'hero_text' => ['Introductietekst', 'text'],
            'hero_photo' => ['Grote foto', 'photo'],
            'hero_polaroid' => ['Polaroid-foto', 'photo'],
            'hero_polaroid_text' => ['Tekst onder de polaroid', 'line'],
        ],
        'Over mij' => [
            'about_title' => ['Titel', 'line'],
            'about_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'about_photo' => ['Foto van jezelf', 'photo'],
            'about_sign' => ['Ondertekening', 'line'],
        ],
        'Shoots' => [
            'shoots_title' => ['Titel boven de shoots', 'line'],
            'shoots_intro' => ['Korte tekst ernaast', 'line'],
        ],
        'Bruiloft' => [
            'wedding_title' => ['Titel', 'line'],
            'wedding_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'wedding_photo' => ['Foto', 'photo'],
            'wedding_button' => ['Tekst op de knop', 'line'],
        ],
        'Contact en gegevens' => [
            'contact_title' => ['Titel contactblok', 'line'],
            'contact_text' => ['Tekst contactblok', 'text'],
            'email' => ['E-mailadres (hier komen ook de aanvragen binnen)', 'line'],
            'phone' => ['Telefoon / WhatsApp', 'line'],
            'instagram' => ['Instagram-naam (zonder @)', 'line'],
            'region' => ['Regio', 'line'],
            'kvk' => ['KvK-nummer (leeg = niet tonen)', 'line'],
            'btw' => ['Btw-nummer (leeg = niet tonen)', 'line'],
        ],
    ],

    'defaults' => [
        'hero_kicker' => 'met liefde vastgelegd',
        'hero_title' => 'Echte momenten in zacht, warm licht',
        'hero_text' => 'Voor jullie samen, een groeiende buik, die allereerste dagen en het hele gezin. Ontspannen shoots op een plek die bij jullie past, zodat je later terugkijkt en het gevoel weer voelt.',
        'hero_photo' => 'photos/zwanger-koppel-1.jpg',
        'hero_polaroid' => 'photos/newborn-1.jpg',
        'hero_polaroid_text' => 'welkom kleintje',
        'about_title' => 'Ik ben Valerie, en ik hou van echte momenten',
        'about_text' => "Een blik die alles zegt, een kleine hand om een grote vinger, de slappe lach tussen twee poses door. Dat zijn de momenten die ik voor jullie wil vastleggen. Geen stijve poses, maar gewoon jullie, op je mooist.\n\nTijdens de shoot neem ik alle tijd. Ik geef je rustig aanwijzingen, zodat je je op je gemak voelt en de camera vergeet. Het resultaat zijn foto's met zacht licht, warme tinten en heel veel gevoel.",
        'about_photo' => 'photos/valerie.jpg',
        'about_sign' => 'Liefs, Valerie',
        'shoots_title' => 'Kies de shoot die bij jullie past',
        'shoots_intro' => 'Twijfel je? Stuur me gerust een berichtje, dan denk ik met je mee.',
        'wedding_title' => 'Bruiloft',
        'wedding_text' => "Van de zenuwen in de ochtend tot de laatste dans. Ik leg jullie dag vast zoals hij voelde: liefdevol, puur en vol kleine momenten die je anders zou vergeten.\n\nElke bruiloft is anders, daarom maak ik graag een voorstel op maat. Vertel me over jullie dag, de locatie en wat jullie belangrijk vinden.",
        'wedding_photo' => 'photos/bruiloft-1.jpg',
        'wedding_button' => 'Vraag een voorstel aan',
        'contact_title' => 'Zullen we iets moois maken?',
        'contact_text' => 'Wat leuk dat je aan een shoot denkt! Vertel me iets over jullie, dan neem ik zo snel mogelijk contact met je op.',
        'email' => 'hallo@fotosbijvalerie.nl',
        'phone' => '06 12 34 56 78',
        'instagram' => 'fotosbijvalerie',
        'region' => 'Binnen 1 uur vanaf 3247 BN',
        'kvk' => '',
        'btw' => '',
        'terms' => '',
    ],
];
