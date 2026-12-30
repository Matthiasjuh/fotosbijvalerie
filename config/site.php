<?php

/*
| Teksten die Valerie zelf kan aanpassen via Beheer > Teksten.
| 'defaults' is de begintekst; zodra ze iets opslaat wint de database.
*/

return [
    'admin_email' => env('ADMIN_EMAIL', 'valerie@fotosbijvalerie.nl'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Facturen en offertes: uit tot Valerie een ingeschreven bedrijf heeft (Matthias, 30-12-2026).
    // Weer aanzetten: SITE_DOCUMENTS=true in .env (en php artisan config:cache).
    'documents_enabled' => (bool) env('SITE_DOCUMENTS', false),

    'categories' => ['Love', 'Zwangerschap', 'Newborn', 'Gezin', 'Bruiloft'],

    /*
    | Pagina's die een rij eigen foto's kunnen krijgen (Beheer > Foto's > "Laat zien op").
    */
    'photo_pages' => [
        'home' => 'Home',
        'over-mij' => 'Over mij',
        'trouwen' => 'Trouwen',
        'aanbod' => 'Aanbod',
        'kennismaken' => 'Kennismaken',
        'contact' => 'Contact',
    ],

    /*
    | Per pagina: [label, soort]. Soort: line (één regel), text (meerdere regels),
    | photo (foto), select (keuze uit 'options' hieronder), color (kleur, #rrggbb).
    */
    /*
    | Keuzes voor 'select'-velden. Lettertypes komen van Google Fonts: [label, css-naam, google-familie].
    | De eerste is steeds de huidige stijl (Valerie, 30-12-2026).
    */
    'options' => [
        'vat_mode' => ['kor' => 'Geen btw (kleineondernemersregeling)', '21' => '21% btw (zit in je prijzen)'],
        'theme_font_head' => [
            'cormorant' => ['Cormorant Garamond (standaard)', '"Cormorant Garamond",Georgia,serif', 'Cormorant+Garamond:ital,wght@0,400;0,500;1,400'],
            'playfair' => ['Playfair Display', '"Playfair Display",Georgia,serif', 'Playfair+Display:ital,wght@0,400;0,500;1,400'],
            'lora' => ['Lora', 'Lora,Georgia,serif', 'Lora:ital,wght@0,400;0,500;1,400'],
            'baskerville' => ['Libre Baskerville', '"Libre Baskerville",Georgia,serif', 'Libre+Baskerville:ital@0;1'],
            'marcellus' => ['Marcellus', 'Marcellus,Georgia,serif', 'Marcellus'],
            'gilda' => ['Gilda Display', '"Gilda Display",Georgia,serif', 'Gilda+Display'],
        ],
        'theme_font_body' => [
            'jost' => ['Jost (standaard)', 'Jost,system-ui,sans-serif', 'Jost:wght@300;400'],
            'lato' => ['Lato', 'Lato,system-ui,sans-serif', 'Lato:wght@300;400'],
            'montserrat' => ['Montserrat', 'Montserrat,system-ui,sans-serif', 'Montserrat:wght@300;400'],
            'raleway' => ['Raleway', 'Raleway,system-ui,sans-serif', 'Raleway:wght@300;400'],
            'nunito' => ['Nunito Sans', '"Nunito Sans",system-ui,sans-serif', 'Nunito+Sans:wght@300;400'],
            'karla' => ['Karla', 'Karla,system-ui,sans-serif', 'Karla:wght@300;400'],
        ],
        'theme_font_script' => [
            'allura' => ['Allura (standaard)', 'Allura,cursive', 'Allura'],
            'greatvibes' => ['Great Vibes', '"Great Vibes",cursive', 'Great+Vibes'],
            'parisienne' => ['Parisienne', 'Parisienne,cursive', 'Parisienne'],
            'pinyon' => ['Pinyon Script', '"Pinyon Script",cursive', 'Pinyon+Script'],
            'sacramento' => ['Sacramento', 'Sacramento,cursive', 'Sacramento'],
            'mrsdelafield' => ['Mrs Saint Delafield', '"Mrs Saint Delafield",cursive', 'Mrs+Saint+Delafield'],
            'none' => ['Geen sierletter (schuin in de titelletter)', null, null],
        ],
    ],

    // Deze groepen staan op Beheer > Instellingen, de rest op Pagina's en teksten.
    'settings_groups' => ['Gegevens', 'Uitstraling', 'Facturen en offertes'],

    'theme_keys' => ['theme_font_head', 'theme_font_body', 'theme_font_script', 'theme_ink', 'theme_accent', 'theme_beige', 'theme_soft', 'theme_bg'],

    'groups' => [
        'Uitstraling' => [
            'theme_font_head' => ['Letter voor titels', 'select'],
            'theme_font_body' => ['Letter voor gewone tekst', 'select'],
            'theme_font_script' => ['Sierletter (de kleine sierlijke woordjes)', 'select'],
            'theme_ink' => ['Kleur van de tekst', 'color'],
            'theme_accent' => ['Accentkleur (knoppen, sierwoorden)', 'color'],
            'theme_beige' => ['Kleur van lijntjes en kaders', 'color'],
            'theme_soft' => ['Kleur van de lichte vlakken', 'color'],
            'theme_bg' => ['Achtergrond', 'color'],
        ],
        'Slot (binnenkort-pagina)' => [
            'lock_script' => ['Sierwoord', 'line'],
            'lock_title' => ['Titel', 'line'],
            'lock_text' => ['Tekst', 'text'],
            'lock_photo' => ['Foto op de achtergrond (wazig, met een kijkgaatje)', 'photo'],
        ],
        'Algemeen' => [
            'site_name' => ['Naam van je bedrijf', 'line'],
            'logo' => ['Logo (leeg = je naam in letters)', 'photo'],
            'book_button' => ['Knop rechtsboven', 'line'],
            'footer_text' => ['Korte zin onderaan elke pagina', 'line'],
        ],
        'Home' => [
            'hero_photo' => ['Grote foto bovenaan', 'photo'],
            'home_script' => ['Sierwoord boven je naam', 'line'],
            'intro_text' => ['Korte tekst onder de grote foto', 'text'],
            'home_portfolio_title' => ['Titel boven de foto\'s', 'line'],
            'home_blog_title' => ['Titel boven de blogs', 'line'],
        ],
        'Over mij' => [
            'about_script' => ['Sierwoord boven de titel', 'line'],
            'about_title' => ['Titel', 'line'],
            'about_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'about_photo' => ['Foto van jezelf', 'photo'],
            'about_caption' => ['Naam bij je foto', 'line'],
            'about_facts' => ['Weetjes (één per regel: getal | tekst)', 'text'],
            'about_sign' => ['Ondertekening', 'line'],
        ],
        'Zo werkt het' => [
            'steps_title' => ['Titel', 'line'],
            'step1_title' => ['Stap 1: titel', 'line'], 'step1_text' => ['Stap 1: tekst', 'text'],
            'step2_title' => ['Stap 2: titel', 'line'], 'step2_text' => ['Stap 2: tekst', 'text'],
            'step3_title' => ['Stap 3: titel', 'line'], 'step3_text' => ['Stap 3: tekst', 'text'],
            'step4_title' => ['Stap 4: titel', 'line'], 'step4_text' => ['Stap 4: tekst', 'text'],
        ],
        'Portfolio' => [
            'portfolio_script' => ['Sierwoord boven de titel', 'line'],
            'portfolio_title' => ['Titel', 'line'],
            'portfolio_intro' => ['Korte tekst onder de titel', 'text'],
        ],
        'Blog' => [
            'blog_script' => ['Sierwoord boven de titel', 'line'],
            'blog_title' => ['Titel', 'line'],
            'blog_intro' => ['Korte tekst onder de titel', 'text'],
            'blog_button' => ['Knop onder elk blogbericht', 'line'],
        ],
        'Trouwen' => [
            'wedding_script' => ['Sierwoord boven de titel', 'line'],
            'wedding_title' => ['Titel', 'line'],
            'wedding_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'wedding_photo' => ['Foto', 'photo'],
            'wedding_price' => ['Prijs (op de aanbod-pagina)', 'line'],
            'wedding_button' => ['Tekst op de knop', 'line'],
        ],
        'Aanbod' => [
            'shoots_script' => ['Sierwoord boven de titel', 'line'],
            'shoots_title' => ['Titel', 'line'],
            'shoots_intro' => ['Korte tekst onder de titel', 'text'],
            'shoots_button' => ['Knop bij elke shoot', 'line'],
        ],
        'Plan een kennismaking' => [
            'meet_script' => ['Sierwoord boven de titel', 'line'],
            'meet_title' => ['Titel', 'line'],
            'meet_text' => ['Tekst (lege regel = nieuwe alinea)', 'text'],
            'meet_photo' => ['Foto', 'photo'],
            'meet_button' => ['Tekst op de knop', 'line'],
            'meet_options' => ['Manieren om kennis te maken (één per regel)', 'text'],
        ],
        'Contact' => [
            'contact_script' => ['Sierwoord boven de titel', 'line'],
            'contact_title' => ['Titel', 'line'],
            'contact_text' => ['Tekst', 'text'],
            'contact_button' => ['Knop in het contactblok onderaan pagina\'s', 'line'],
            'contact_thanks' => ['Bedankt-tekst na het versturen', 'text'],
        ],
        'Gegevens' => [
            'email' => ['E-mailadres (hier komen ook de aanvragen binnen)', 'line'],
            'phone' => ['Telefoon / WhatsApp', 'line'],
            'instagram' => ['Instagram-naam (zonder @)', 'line'],
            'address' => ['Adres (leeg = niet tonen op de website)', 'text'],
            'region' => ['Regio', 'line'],
            'kvk' => ['KvK-nummer (leeg = niet tonen)', 'line'],
            'btw' => ['Btw-nummer (leeg = niet tonen)', 'line'],
        ],
        'Facturen en offertes' => [
            'invoice_name' => ['Naam op facturen (leeg = je bedrijfsnaam)', 'line'],
            'invoice_address' => ['Adres op facturen (straat, postcode en plaats)', 'text'],
            'iban' => ['IBAN (rekeningnummer)', 'line'],
            'vat_mode' => ['Btw op facturen', 'select'],
            'payment_days' => ['Betaaltermijn in dagen', 'line'],
            'quote_days' => ['Offerte geldig (dagen)', 'line'],
            'invoice_footer' => ['Tekst onderaan elke factuur en offerte', 'text'],
        ],
    ],

    'defaults' => [
        // Slot op de site (Matthias, 30-12-2026): staat aan tot Valerie het in het beheer uitzet.
        // In tests standaard uit (phpunit.xml: SITE_LOCKED_DEFAULT=0).
        'site_locked' => env('SITE_LOCKED_DEFAULT', '1'),
        'lock_script' => 'binnenkort',
        'lock_title' => 'Er wordt iets moois ontwikkeld',
        'lock_text' => 'Achter dit gordijn krijgt mijn nieuwe website zijn laatste details. Nog even geduld, het is bijna zover.',
        'lock_photo' => 'photos/zwanger-koppel-1.jpg',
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
        'wedding_title' => 'Trouwen',
        'wedding_text' => "Van de zenuwen in de ochtend tot de laatste dans. Ik leg jullie dag vast zoals hij voelde: liefdevol, puur en vol kleine momenten die je anders zou vergeten.\n\nElke bruiloft is anders, daarom maak ik graag een voorstel op maat. Vertel me over jullie dag, de locatie en wat jullie belangrijk vinden.",
        'wedding_photo' => 'photos/bruiloft-1.jpg',
        'wedding_button' => 'Vraag een voorstel aan',
        'contact_title' => 'Zullen we iets moois maken?',
        'contact_text' => 'Wat leuk dat je aan een shoot denkt! Vertel me iets over jullie, dan neem ik zo snel mogelijk contact met je op.',
        'email' => 'hallo@fotosbijvalerie.nl',
        'phone' => '06 12 34 56 78',
        'instagram' => 'fotosbijvalerie',
        'region' => 'Binnen 1 uur vanaf 3247 BN',
        'address' => '',
        'kvk' => '',
        'btw' => '',
        'terms' => '',
        'theme_font_head' => 'cormorant',
        'theme_font_body' => 'jost',
        'theme_font_script' => 'allura',
        'theme_ink' => '#5a4036',
        'theme_accent' => '#7b5e57',
        'theme_beige' => '#e8d9c8',
        'theme_soft' => '#faf5ef',
        'theme_bg' => '#ffffff',
        'book_button' => 'Boek een shoot',
        'footer_text' => 'Love-, zwangerschaps-, newborn-, gezins- en bruiloftsfotografie.',
        'home_script' => 'welkom',
        'home_portfolio_title' => 'Een kijkje in mijn werk',
        'home_blog_title' => 'Verhalen en tips',
        'about_script' => 'leuk dat je er bent',
        'about_caption' => 'Valerie',
        'about_facts' => "50+ | foto's per shoot\n4 weken | en je foto's staan online\n1 uur | reisafstand vanaf 3247 BN",
        'steps_title' => "Van eerste berichtje tot jullie foto's",
        'step1_title' => 'Kennismaken',
        'step1_text' => 'Je stuurt een aanvraag en we bespreken wat je voor ogen hebt: de sfeer, de plek en het moment.',
        'step2_title' => 'Plannen',
        'step2_text' => 'We kiezen samen een datum en een locatie naar keuze binnen een uur van 3247 BN, of bij jullie thuis.',
        'step3_title' => 'De shoot',
        'step3_text' => 'Ontspannen en zonder haast. Ik help je met houdingen, jullie hoeven alleen maar jezelf te zijn.',
        'step4_title' => "Jullie foto's",
        'step4_text' => "Binnen 4 weken staan de bewerkte foto's in hoge resolutie online voor jullie klaar.",
        'portfolio_script' => 'portfolio',
        'portfolio_title' => 'Een kijkje in mijn werk',
        'portfolio_intro' => '',
        'blog_script' => 'blog',
        'blog_title' => 'Verhalen en tips',
        'blog_intro' => 'Achter de schermen van mijn shoots, en tips om je goed voor te bereiden.',
        'blog_button' => 'Plan je eigen shoot',
        'wedding_script' => 'jullie grote dag',
        'wedding_price' => 'Prijs op aanvraag',
        'shoots_script' => 'aanbod',
        'shoots_button' => 'Boek deze shoot',
        'meet_script' => 'eerst even kennismaken?',
        'meet_title' => 'Plan een kennismaking',
        'meet_text' => "Wil je eerst weten wie ik ben voordat je een shoot boekt? Heel begrijpelijk! We drinken een kop koffie of bellen even, helemaal vrijblijvend.\n\nZo kun je al je vragen stellen en voelen of het klikt.",
        'meet_photo' => 'photos/portret-1.jpg',
        'meet_button' => 'Plan een kennismaking',
        'meet_options' => "Koffie drinken\nVideobellen\nTelefonisch",
        'contact_script' => 'contact',
        'contact_button' => 'Plan je shoot',
        'contact_thanks' => 'Je bericht is binnen. Ik neem zo snel mogelijk contact met je op.',
        'invoice_name' => '',
        'invoice_address' => '',
        'iban' => '',
        'vat_mode' => 'kor',
        'payment_days' => '14',
        'quote_days' => '30',
        'invoice_footer' => 'Dank je wel voor je vertrouwen!',
    ],
];
