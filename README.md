# Foto's bij Valerie

Website voor fotograaf Valerie (@fotosbijvalerie): publieke site + eigen beheer onder `/beheer`.
Laravel 13, SQLite, geen build-stap (plain CSS/JS in `public/`). Licht genoeg om als extra app naast KBM op dezelfde server te draaien.

## Wat Valerie zelf kan beheren (`/beheer`)
- **Pagina's en teksten**: elke tekst en vaste foto per pagina (Home, Over mij, Zo werkt het, Portfolio, Blog, Trouwen, Aanbod, Kennismaken, Contact), gegevens en factuurgegevens
- **Aanbod (shoots)**: toevoegen, wijzigen, verbergen, volgorde, foto
- **Foto's**: meerdere tegelijk uploaden (automatisch verkleind tot 2000px), categorie, portfolio en een fotorij per pagina
- **Facturen en offertes**: met klant, regels (snel een shoot toevoegen), btw of kleineondernemersregeling, afdrukken/opslaan als pdf, offerte omzetten naar factuur, status en betaald
- **Kennismaking**: formulier op `/kennismaken`; komt bij Aanvragen met het label "kennismaking"
- **Blog**: berichten met omslagfoto, foto's in de tekst, concept of gepland publiceren
- **Algemene voorwaarden**
- **Aanvragen** uit het contactformulier (komen ook per mail binnen op het ingestelde e-mailadres)
- **Wachtwoord** wijzigen

## Lokaal draaien
```
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed      # print het beheer-account
php artisan storage:link
php artisan serve
php artisan test
```

## Deploy op Cloudways (extra app op de bestaande server, geen nieuwe server)
1. Cloudways > Applications > Add Application > **zelfde server als KBM** > type *Custom PHP*, naam `fotosbijvalerie`.
2. Application Settings: webroot `public_html/public`, PHP 8.4 (server-breed).
3. Deployment via Git: repo `Matthiasjuh/fotosbijvalerie`, branch `main`, pad `public_html`.
4. Via ssh in `public_html`:
   ```
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   # in .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://<cloudways-url>,
   #          ADMIN_EMAIL=..., ADMIN_PASSWORD=..., MAIL_* (SMTP voor aanvraag-mails)
   php artisan key:generate --force
   touch database/database.sqlite
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   chmod -R ug+rw storage bootstrap/cache database
   ```
5. Updates: git pull (of Cloudways "Pull"), daarna `composer install --no-dev -o && php artisan migrate --force && php artisan config:cache && php artisan view:cache`.
6. Domein later: Cloudways > Domain Management + SSL (Let's Encrypt), en `APP_URL` aanpassen.

Backups: alles staat in `database/database.sqlite` en `storage/app/public` (foto's). Die twee meenemen in de Cloudways-backup is genoeg.
