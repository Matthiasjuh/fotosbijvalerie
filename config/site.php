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
        'Naam en logo' => [
            'site_name' => ['Naam van je bedrijf', 'line'],
            'logo' => ['Logo (leeg = je naam in letters)', 'photo'],
        ],
        'Homepage' => [
            'hero_photo' => ['Grote foto bovenaan', 'photo'],
            'intro_text' => ['Korte tekst onder de grote foto', 'text'],
        ],
        'Over mij' => [
            'about_title' => ['Titel', 'line'],
            'about_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'about_photo' => ['Foto van jezelf (met "Valerie" erbij)', 'photo'],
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
        'site_name' => 'Valerie fotografie',
        'logo' => '',
        'hero_photo' => 'photos/zwanger-koppel-1.jpg',
        'intro_text' => 'Love-, zwangerschaps-, newborn-, gezins- en bruiloftsfotografie.',
        'about_title' => 'Over mij',
        'about_text' => 'Hier komt binnenkort mijn verhaal.',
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
