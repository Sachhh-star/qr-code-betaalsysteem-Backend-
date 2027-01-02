# QR-code menukaart & betaalsysteem – Backend

**Schoolproject 37** – Software Developer, mbo niveau 4 – Alfa-college Groningen

Gasten scannen de QR-code op hun tafel, bekijken de menukaart met allergenen, bestellen en betalen op hun eigen telefoon. De keuken ziet nieuwe bestellingen direct op een eigen scherm.

Dit is de **backend**: een REST API in Laravel die JSON terugstuurt naar de React-frontend.

---

## Team

| Naam | Rol |
|---|---|
| **Beam** | Projectleider, backend en database, documentatie, Git-beheer, mockups mobiel |
| **Safa** | Frontend (React), planning, mockups website |
| **Luoxi** | ERD / database-ontwerp |
| **Marouf** | Tester |

> Op 26 november heeft Salam de school verlaten. Safa heeft haar taken in de frontend overgenomen.

---

## Technieken

| Onderdeel | Techniek |
|---|---|
| Backend | Laravel 13 (PHP 8.3) |
| Database | MySQL (via MAMP) |
| Frontend | React (aparte app en repository) |
| Communicatie | REST API met JSON |
| Testen | Pest |
| Betalen | **Stripe** (alleen testmodus), via Stripe Checkout – nog te bouwen |
| Realtime keukenscherm | WebSockets met **Laravel Reverb** (kanaal `kitchen`, poort 8080) |

---

## Installatie

### Wat heb je nodig?
- PHP 8.3 of hoger
- Composer
- Node.js en npm
- MySQL (bijvoorbeeld via MAMP)

### Stappen
1. Haal de code op:
   ```bash
   git clone https://github.com/Sachhh-star/qr-code-betaalsysteem-Backend-.git
   cd qr-code-betaalsysteem-Backend-
   ```
2. Installeer de PHP-pakketten:
   ```bash
   composer install
   ```
3. Maak je eigen `.env`-bestand en een app-sleutel:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Start **MySQL** in MAMP (alleen MySQL, niet Apache).
5. Pas in `.env` de database-regels aan:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=qr_betaalsysteem
   DB_USERNAME=root
   DB_PASSWORD=root
   ```
6. Maak de tabellen aan **en** vul ze met testgegevens (Laravel vraagt of het de database mag maken → **yes**):
   ```bash
   php artisan migrate --seed
   ```
   Je krijgt dan 14 allergenen, 4 categorieën, 10 tafels, 9 gerechten en 1 testgebruiker.

   Wil je later de database helemaal **leeg maken en opnieuw opbouwen**?
   ```bash
   php artisan migrate:fresh --seed
   ```
   > ⚠️ `migrate:fresh` **verwijdert alle tabellen en gegevens**. Gebruik dit alleen op je eigen computer tijdens het ontwikkelen, **nooit** op een echte server.
7. Start de server:
   ```bash
   php artisan serve
   ```
   De backend draait nu op `http://127.0.0.1:8000`.
8. Draai de automatische tests (gebruikt een **aparte** database in het geheugen, je echte data blijft veilig):
   ```bash
   php artisan test
   ```

> ⚠️ **Let op:** het bestand `.env` staat **niet** in Git, omdat er wachtwoorden in staan. Iedereen maakt zijn eigen `.env` op basis van `.env.example`.

### Bekend probleem op Windows
Op de laptop van Beam blokkeert Windows (Smart App Control) de PHP van **Laravel Herd**. Daarom gebruiken we de PHP van **MAMP** met `php artisan serve` in plaats van een `.test`-adres van Herd.

---

## Database

Het volledige ontwerp staat in [`docs/erd.md`](docs/erd.md) en [`docs/ERD-datamodel.docx`](docs/ERD-datamodel.docx).

![ERD](docs/erd.png)

| Tabel | Model | Inhoud |
|---|---|---|
| `users` | `User` | Medewerkers die inloggen, met een **rol** |
| `restaurant_tables` | `RestaurantTable` | Tafels met een uniek nummer en een geheime QR-code |
| `categories` | `Category` | Groepen op de menukaart (voorgerecht, drinken …) |
| `dishes` | `Dish` | Gerechten met prijs en "uitverkocht" |
| `allergens` | `Allergen` | Lijst met allergenen |
| `allergen_dish` | – | Koppeltabel: welk gerecht heeft welke allergenen |
| `orders` | `Order` | Bestelling van een tafel met een status voor de keuken |
| `order_items` | `OrderItem` | Regels van een bestelling (gerecht, aantal, prijs) |
| `payments` | `Payment` | Betaalpogingen via Stripe |

---

## API

De backend is een **REST API** die **JSON** terugstuurt.

**Waarom een eigen API?** De frontend (React) is een **aparte applicatie**. React kan niet zelf bij de database. Daarom vraagt React de gegevens op bij deze API. Zo kunnen frontend en backend los van elkaar gebouwd en getest worden.

De enige **externe** API die we gebruiken is die van **Stripe** (betalen in testmodus). De opdracht laat de keuze tussen Mollie en Stripe; het team koos Stripe (9 december).

### Endpoints

| Methode | Adres | Wie | Wat | Status |
|---|---|---|---|---|
| `GET` | `/api/menu` | Gast | Menukaart: categorieën met gerechten en allergenen | ✅ klaar |
| `POST` | `/api/login` | Personeel | Inloggen met e-mail en wachtwoord → token (max. 5 pogingen per minuut) | ✅ klaar |
| `POST` | `/api/logout` | Personeel (ingelogd) | Uitloggen (token wordt ongeldig) | ✅ klaar |
| `GET` | `/api/me` | Personeel (ingelogd) | Wie ben ik? (id, naam, e-mail, rol) | ✅ klaar |
| `GET` | `/api/tables/{qr_token}` | Gast | Bij welke tafel hoort deze QR-code? Geeft `id` en `number`, of 404 | ✅ klaar |
| `POST` | `/api/orders` | Gast | Bestelling plaatsen (max. 10 per minuut). Geeft 201, of 422 bij foute invoer | ✅ klaar |
| `GET` | `/api/orders` | Keuken, bediening, beheerder (ingelogd) | Alle open bestellingen, oudste eerst, met allergenen en opmerkingen | ✅ klaar |
| `PATCH` | `/api/orders/{id}` | Keuken, bediening, beheerder (ingelogd) | Status aanpassen: `nieuw`, `in_bereiding`, `klaar`, `uitgeserveerd` | ✅ klaar |
| `PATCH` | `/api/dishes/{id}` | Keuken, bediening, beheerder (ingelogd) | Gerecht op uitverkocht of weer beschikbaar zetten (`is_available`) | ✅ klaar |
| `GET` | `/api/tables` | Beheerder (ingelogd) | Lijst van alle tafels (`id`, `number`), zonder `qr_token` | ✅ klaar |
| `GET` | `/api/tables/{id}/qr` | Beheerder (ingelogd) | QR-code van een tafel als SVG-afbeelding | ✅ klaar |
| `POST` | `/api/orders/{id}/checkout` | Gast (met `qr_token` van de tafel) | Stripe-betaalpagina maken → `checkout_url` | ✅ klaar |
| `GET` | `/api/payments/verify?session_id=...` | Gast | Bij Stripe nagaan of er echt betaald is → `open` of `betaald` | ✅ klaar |

Alle routes bekijken: `php artisan route:list`

### Voorbeeld: `GET /api/menu`
Alle antwoorden staan in een **`data`**-veld (standaard bij Laravel API Resources). In React gebruik je dus `response.data`.

```json
{
  "data": [
    {
      "id": 1,
      "name": "Voorgerecht",
      "dishes": [
        {
          "id": 1,
          "name": "Tomatensoep",
          "description": "Huisgemaakte soep van verse tomaten",
          "price": "6.50",
          "is_available": true,
          "allergens": ["Gluten", "Selderij"]
        }
      ]
    }
  ]
}
```

---

## Logboek: wat is gedaan en hoe is het getest?

### Stap 1 – Laravel installeren (19 november)
**Gedaan**
- Laravel 13 geïnstalleerd met `laravel new backend`.
- **Geen** starter kit gekozen, omdat de schermen in een **aparte frontend-app** worden gemaakt. De backend stuurt alleen JSON. (Eerst was Angular gekozen; op 26 november is het team overgestapt op React. Omdat de backend alleen JSON stuurt, hoefde daarvoor niets aan de backend te veranderen.)
- Pest gekozen als testframework.

**Getest**
- `php artisan serve` gestart en `http://127.0.0.1:8000` geopend → de welkomstpagina van Laravel was zichtbaar. ✅
- `php artisan --version` → `Laravel Framework 13.43.0`. ✅

---

### Stap 2 – MySQL koppelen (19 november)
**Gedaan**
- In `.env` de database ingesteld: `DB_CONNECTION=mysql` en `DB_DATABASE=qr_betaalsysteem`.

**Getest**
- `php artisan migrate` → Laravel maakte de database aan en de standaardtabellen kregen `DONE`. ✅
- In phpMyAdmin stond de database `qr_betaalsysteem` met 9 tabellen (`users`, `cache`, `jobs` …). ✅

**Geleerd**
- `DB_CONNECTION` is het **soort** database, `DB_DATABASE` is de **naam**.
- De database `mysql` in phpMyAdmin is een systeemdatabase van MySQL. Daar zetten we nooit eigen tabellen in.

---

### Stap 3 – Tabel `restaurant_tables` (19 november)
**Gedaan**
- Model en migration gemaakt met `php artisan make:model RestaurantTable -m`.
- Kolommen: `number` (uniek), `qr_token` (uniek), `is_active` (standaard waar).

**Getest**
- `php artisan migrate` → `create_restaurant_tables_table ... DONE`. ✅
- In MySQL gecontroleerd: `number` en `qr_token` hebben een **UNIQUE**-index, `is_active` heeft **default 1**. ✅

**Waarom zo?**
- `number` is uniek: twee tafels met hetzelfde nummer zou betekenen dat het eten bij de verkeerde tafel komt.
- `qr_token` is een geheime code. Met alleen een tafelnummer in de link zou iemand thuis voor een andere tafel kunnen bestellen.

---

### Stap 4 – Tabellen `categories` en `allergens` (20 november)
**Gedaan**
- `categories`: `name` (uniek) en `sort_order` (standaard 0).
- `allergens`: `name` (uniek).
- Model `Allergens` hernoemd naar `Allergen`, omdat een model in Laravel **enkelvoud** moet zijn.

**Getest**
- `php artisan migrate:status` → beide migrations staan op **Ran**. ✅

**Waarom zo?**
- Een naam is uniek, zodat er nooit twee keer "Drinken" of twee keer "Noten" bestaat. Bij allergenen is dat extra belangrijk voor de veiligheid van gasten.

---

### Stap 5 – Tabel `dishes` en koppeltabel `allergen_dish` (20 november)
**Gedaan**
- `dishes` met de eerste **foreign key**: `category_id` verwijst naar `categories`.
- Kolommen: `name`, `description` (lange tekst), `price` (decimal 8,2), `image` (mag leeg), `is_available` (standaard waar).
- Koppeltabel `allergen_dish` met `allergen_id` en `dish_id`, allebei met `cascadeOnDelete()`.

**Getest**
- `php artisan migrate` → beide tabellen `DONE`. ✅

**Waarom zo?**
- `dishes` kan pas gemaakt worden **nadat** `categories` bestaat, want een foreign key kan niet verwijzen naar een tabel die nog niet bestaat.
- Een gerecht kan **meerdere** allergenen hebben, en één kolom kan maar één waarde bevatten. Daarom een koppeltabel (veel-op-veel).

---

### Stap 6 – Tabellen `orders`, `order_items` en `payments` (20 en 25 november)
**Gedaan**
- `orders`: `restaurant_table_id`, `status` als **enum** (`nieuw`, `in_bereiding`, `klaar`, `uitgeserveerd`, standaard `nieuw`), `total_price`.
- `order_items`: `order_id` (met cascade), `dish_id`, `quantity`, `unit_price`, `note` (mag leeg).
- `payments`: `order_id`, `provider`, `provider_payment_id` (uniek), `amount`, `status` als enum (`open`, `betaald`, `mislukt`, standaard `open`).

**Getest**
- `php artisan migrate` → alle drie `DONE`. ✅

**Waarom zo?**
- `status` is een **enum**: de database accepteert alleen de afgesproken waarden. Een typfout zoals "klaaar" kan dus niet.
- `unit_price` wordt opgeslagen bij de bestelling. Als de prijs later verandert, kloppen oude bestellingen nog steeds.
- Bij `orders` → `restaurant_tables` en bij `payments` → `orders` is **geen** `cascadeOnDelete()` gebruikt. Bestellingen en betalingen zijn financiële gegevens en mogen niet verdwijnen. Een tafel zet je uit met `is_active = false` in plaats van hem te verwijderen.

---

### Stap 7 – Kolom `role` in `users` (25 november)
**Gedaan**
- Nieuwe migration met `php artisan make:migration add_role_to_users_table --table=users`.
- `up()`: kolom `role` als enum (`beheerder`, `bediening`, `keuken`), standaard `bediening`, na `email`.
- `down()`: kolom `role` weer verwijderen met `dropColumn('role')`.

**Getest**
- `php artisan migrate` → `DONE`. ✅
- In MySQL gecontroleerd: `role` staat na `email` en heeft default `bediening`. ✅

**Waarom zo?**
- Standaard krijgt een nieuwe gebruiker de **minste rechten** (*principle of least privilege*). Zo wordt niemand per ongeluk beheerder.

---

### Stap 8 – Relaties tussen de models (25 november)
**Gedaan**

| Model | Relaties |
|---|---|
| `Category` | `dishes()` → hasMany |
| `Dish` | `category()` → belongsTo, `allergens()` → belongsToMany |
| `Allergen` | `dishes()` → belongsToMany |
| `RestaurantTable` | `orders()` → hasMany |
| `Order` | `restaurantTable()` → belongsTo, `orderItems()` → hasMany, `payments()` → hasMany |
| `OrderItem` | `order()` → belongsTo, `dish()` → belongsTo |
| `Payment` | `order()` → belongsTo |

**Getest met Tinker** (`php artisan tinker`)
- Categorie "Hoofdgerecht" en gerecht "Pizza Margherita" aangemaakt.
- `$dish->category->name` → `"Hoofdgerecht"`. ✅ (belongsTo werkt)
- `$category->dishes` → lijst met "Pizza Margherita". ✅ (hasMany werkt)
- Allergeen "Gluten" aan de pizza gekoppeld: `$dish->allergens` → "Gluten" en `$allergen->dishes` → "Pizza Margherita". ✅ (belongsToMany werkt via `allergen_dish`)
- `$table->orders()` en `$order->orderItems()` → geven een HasMany-relatie terug. ✅

**Geleerd**
- De kant met de foreign key gebruikt `belongsTo`, de andere kant `hasMany`.
- Bij veel-op-veel gebruiken beide kanten `belongsToMany`.
- Een functie die **één** ding teruggeeft heeft een enkelvoudige naam (`category`), een functie die **meerdere** dingen teruggeeft een meervoudige naam (`dishes`).

---

### Stap 9 – `Fillable` in de models (25 november)
**Gedaan**
- In alle 7 eigen models een `#[Fillable([...])]` toegevoegd, met alle kolommen behalve `id` en de timestamps.

| Model | Fillable |
|---|---|
| `RestaurantTable` | `number`, `qr_token`, `is_active` |
| `Category` | `name`, `sort_order` |
| `Allergen` | `name` |
| `Dish` | `category_id`, `name`, `description`, `price`, `image`, `is_available` |
| `Order` | `restaurant_table_id`, `status`, `total_price` |
| `OrderItem` | `order_id`, `dish_id`, `quantity`, `unit_price`, `note` |
| `Payment` | `order_id`, `provider`, `provider_payment_id`, `amount`, `status` |

**Getest met Tinker**
- Met `create([...])` in één keer een tafel, categorie, allergeen, gerecht, bestelling, bestelregel en betaling gemaakt. Er kwam **geen** `MassAssignmentException`. ✅
- Standaardwaarden werken: een nieuwe tafel is actief (`is_active = 1`), een nieuwe bestelling heeft status `nieuw`, een nieuwe betaling heeft status `open`. ✅
- `$order->orderItems()->count()` → `1`. ✅
- **Beveiligingstest:** een gebruiker gemaakt met `role => 'beheerder'` erbij. Omdat `role` **niet** in de Fillable van `User` staat, werd dat genegeerd: de gebruiker kreeg de standaardrol `bediening`. Het wachtwoord werd automatisch **gehasht** opgeslagen. ✅
- Alle testgegevens daarna weer verwijderd.

**Waarom zo?**
- *Mass assignment* is het in één keer invullen van meerdere kolommen. Met `Fillable` leggen we vast welke kolommen dat mogen. Velden die niet in de lijst staan, worden genegeerd.
- `role` staat bewust **niet** in de Fillable van `User`. Anders zou iemand bij het registreren zelf `role = beheerder` kunnen meesturen. De rol wordt later alleen door een beheerder ingesteld.

---

### Stap 10 – Seeder voor allergenen (25 november)
**Gedaan**
- Seeder gemaakt met `php artisan make:seeder AllergenSeeder`.
- In `run()` een lijst met de **14 allergenen** die in de EU verplicht zijn: Gluten, Schaaldieren, Eieren, Vis, Pinda's, Soja, Melk, Noten, Selderij, Mosterd, Sesamzaad, Sulfiet, Lupine en Weekdieren.
- Met een `foreach`-lus wordt voor elke naam één allergeen gemaakt met `Allergen::create(['name' => $name])`.

**Getest**
- `php artisan db:seed --class=AllergenSeeder` → `DONE`. ✅
- In de database gecontroleerd: er staan precies **14** allergenen in de tabel. ✅
- De seeder een **tweede keer** uitgevoerd → foutmelding `Duplicate entry 'Gluten' for key 'allergens_name_unique'`. ✅ Dit bewijst dat de `unique()`-regel uit de migration werkt: hetzelfde allergeen kan nooit twee keer bestaan.
- Daarna `create` vervangen door **`firstOrCreate`** en de seeder opnieuw uitgevoerd → `DONE` zonder foutmelding, en nog steeds precies **14** allergenen (geen dubbele). ✅

**Waarom `firstOrCreate`?**
- `firstOrCreate` zoekt eerst of het allergeen al bestaat. Bestaat het al, dan doet hij niets. Zo kan iedereen in het team de seeder veilig meerdere keren uitvoeren.

**Waarom zo?**
- Met een seeder krijgt iedereen in het team (ook Safa voor de frontend) met één commando **dezelfde testgegevens**.
- Een seeder vult de database **één keer** bij het opzetten van het project. De app zelf leest de gegevens daarna alleen uit de database.

---

### Stap 11 – Seeder voor categorieën (25 november)
**Gedaan**
- Seeder gemaakt met `php artisan make:seeder CategorySeeder`.
- Een lijst met **naam => volgorde**: Voorgerecht (1), Hoofdgerecht (2), Nagerecht (3), Drinken (4).
- Met `foreach ($categories as $name => $order)` en `Category::firstOrCreate(['name' => $name], ['sort_order' => $order])`.

**Getest**
- `php artisan db:seed --class=CategorySeeder` → `DONE`. ✅
- In phpMyAdmin (`categories` → Browse) staan 4 categorieën. ✅
- `Hoofdgerecht` bestond al (uit de Tinker-test van stap 8). `firstOrCreate` heeft hem **gevonden** en geen tweede gemaakt. ✅ Daarom heeft deze nog `sort_order = 0`. Dit lossen we op door de database straks schoon op te bouwen.

**Waarom zo?**
- `firstOrCreate` heeft twee delen: het **eerste deel** gebruikt hij om te **zoeken**, het **tweede deel** vult hij alleen in als hij een **nieuwe** rij maakt.
- We zoeken op `name`, omdat die kolom **uniek** is. Op `sort_order` zoeken kan niet, want twee categorieën kunnen hetzelfde volgnummer hebben.

---

### Stap 12 – Seeder voor tafels (25 november)
**Gedaan**
- Seeder gemaakt met `php artisan make:seeder RestaurantTableSeeder`.
- Met een `for`-lus van 1 tot en met 10 worden **10 tafels** gemaakt.
- Elke tafel krijgt een willekeurige `qr_token` van 32 tekens met `Str::random(32)`.
- `RestaurantTable::firstOrCreate(['number' => $i], ['qr_token' => Str::random(32)])`.

**Getest**
- `php artisan db:seed --class=RestaurantTableSeeder` → `DONE`. ✅
- In de database: **10 tafels** (nummer 1 t/m 10), **10 verschillende** tokens van 32 tekens, en alle tafels actief (`is_active = 1`). ✅
- De seeder een **tweede keer** uitgevoerd → `DONE`, nog steeds 10 tafels, en de token van tafel 1 is **niet veranderd**. ✅

**Waarom zo?**
- We zoeken op `number` (uniek en vast). De `qr_token` staat in het tweede deel, zodat hij alleen bij het **maken** van een tafel wordt bedacht.
- De `qr_token` blijft daarna **altijd hetzelfde**, ook als er nieuwe gasten aan de tafel komen. De QR-code wordt namelijk als sticker op de tafel geplakt. Elke gast maakt wel een **nieuwe bestelling** (`orders`) die bij die tafel hoort.
- Een willekeurige token is veiliger dan alleen het tafelnummer: niemand kan raden welke link bij een andere tafel hoort.

---

### Stap 13 – Seeder voor gerechten met allergenen (26 november)
**Gedaan**
- Seeder gemaakt met `php artisan make:seeder DishSeeder`.
- Een lijst met **9 gerechten**. Per gerecht: naam, **naam** van de categorie, beschrijving, prijs en een lijst met allergenen.
- In een `foreach`-lus per gerecht drie stappen:
  1. De categorie zoeken op naam: `Category::where('name', ...)->first()`.
  2. Het gerecht maken: `Dish::firstOrCreate(['name' => ...], ['category_id' => ..., 'description' => ..., 'price' => ...])`.
  3. De allergenen koppelen: `Allergen::whereIn('name', [...])->pluck('id')` en daarna `$dish->allergens()->sync(...)`.

**Getest**
- `php artisan db:seed --class=DishSeeder` → zonder fouten. ✅
- In de database: **9 gerechten**, elk met de juiste categorie. ✅
- In de koppeltabel `allergen_dish`: **15 rijen**, precies het aantal allergenen uit de lijst. ✅
- In Tinker: `Dish::where('name', 'Chocoladetaart')->first()->allergens->pluck('name')` → `Eieren, Gluten, Melk, Noten`. ✅
- Fruitsalade en Cola hebben **geen** allergenen. ✅
- Pizza Margherita bestond al uit de Tinker-test en is **niet dubbel** gemaakt. Wel heeft hij daardoor nog de oude prijs (€ 10,50 in plaats van € 12,50). Dit lossen we op door de database schoon op te bouwen.

**Waarom zo?**
- In de seeder staat de **naam** van de categorie en niet het `id`. Een `id` kan op elke computer anders zijn (bij Beam heeft "Voorgerecht" id 3, bij Safa misschien id 1). De naam is overal hetzelfde.
- `where` zoekt op **één** waarde, `whereIn` zoekt op **meerdere** waarden tegelijk.
- `sync` zorgt dat een gerecht **precies** de allergenen uit de lijst heeft: niet meer en niet minder.

---

### Stap 14 – Alle seeders samen en de database schoon opbouwen (26 november)
**Gedaan**
- In `DatabaseSeeder` alle seeders aangeroepen met `$this->call([...])`, in deze volgorde:
  1. `AllergenSeeder`
  2. `CategorySeeder`
  3. `RestaurantTableSeeder`
  4. `DishSeeder`
- De database helemaal opnieuw opgebouwd met `php artisan migrate:fresh --seed`.

**Getest**
- Alle migrations en alle 4 seeders gaven `DONE`. ✅
- Daarna in de database gecontroleerd:

| Tabel | Resultaat | |
|---|---|---|
| `users` | 1 testgebruiker met rol `bediening` | ✅ |
| `allergens` | 14 | ✅ |
| `categories` | 4, met id 1 t/m 4 en `sort_order` 1 t/m 4 (Hoofdgerecht heeft nu goed volgnummer 2) | ✅ |
| `restaurant_tables` | 10, met id 1 t/m 10 (geen gaten meer) | ✅ |
| `dishes` | 9, Pizza Margherita kost nu goed € 12,50 | ✅ |
| `allergen_dish` | 15 | ✅ |
| `orders`, `order_items`, `payments` | leeg (die komen later via de app) | ✅ |

**Waarom zo?**
- De **volgorde** is belangrijk. `DishSeeder` zoekt categorieën en allergenen op. Als die nog niet bestaan, vindt `first()` niets (`null`) en krijg je de fout *"Attempt to read property 'id' on null"*. Daarom eerst de tabellen vullen **waar naar verwezen wordt**, net als bij de migrations.
- Met `migrate:fresh --seed` zijn de oude testgegevens uit Tinker weg en is de database bij **iedereen in het team hetzelfde**.

---

### Stap 15 – Eerste API-endpoint: `GET /api/menu` (30 november)
**Gedaan**
- De API aangezet met `php artisan install:api`. Daarmee kwamen het bestand `routes/api.php` en het pakket **Sanctum** erbij (voor het inloggen van personeel later), plus de tabel `personal_access_tokens`.
- Controller gemaakt met `php artisan make:controller MenuController`.
- In `MenuController` de functie `index()`:
  `return Category::with('dishes.allergens')->orderBy('sort_order')->get();`
- In `routes/api.php` de route:
  `Route::get('/menu', [MenuController::class, 'index']);`

**Getest**
- `php artisan route:list` toont `GET api/menu → MenuController@index`. ✅
- Server gestart met `php artisan serve` en `http://127.0.0.1:8000/api/menu` geopend in de browser. ✅
- De browser toont **JSON** met de 4 categorieën in de goede volgorde (Voorgerecht eerst). In elke categorie staan de gerechten, en in elk gerecht de allergenen. Bijvoorbeeld: Tomatensoep → Gluten en Selderij. ✅

**Waarom zo?**
- Een **route** is het adres (welke URL naar welke controller gaat). Een **controller** haalt de gegevens op via de models en stuurt ze terug.
- `with('dishes.allergens')` haalt de gerechten en allergenen **in één keer** mee. Zo hoeft React maar één verzoek te doen voor het hele menu.
- `orderBy('sort_order')` zorgt voor de goede volgorde op de menukaart. `get()` haalt **alle** rijen op, `first()` zou er maar **één** geven.
- Laravel zet models **automatisch** om naar JSON.

**Nog te verbeteren**
- De JSON bevat nu ook velden die React niet nodig heeft, zoals `created_at`, `updated_at` en `pivot`. Met **API Resources** gaan we bepalen welke velden wel en niet meegestuurd worden.
- ~~`is_available` komt nu als `1` in plaats van `true`.~~ Opgelost in stap 16 met de **casts** van Luoxi.

---

### Stap 16 – Eerste Pull Request: verbeterd `Dish`-model van Luoxi (30 november)
**Gedaan**
- Luoxi werkte op de branch `feature/database` en verbeterde `app/Models/Dish.php`:
  - **casts**: `price` altijd met 2 decimalen, `is_available` als `true`/`false`
  - **return types** op de relaties (`: BelongsTo`, `: BelongsToMany`)
  - een nieuwe relatie `orderItems()`
- Op zijn branch ontstond een **merge conflict** met `main`. Luoxi heeft dat opgelost.
- **Pull Request #1** gemaakt (`feature/database` → `main`).
- Beam heeft de code **gereviewd** (geen conflict-tekens meer, casts en relaties kloppen) en een review-comment achtergelaten.
- De PR is **gemerged** in `main`, en Beam heeft de wijziging opgehaald met `git pull`.

**Getest**
- GitHub gaf **"Able to merge"**: geen conflicten. ✅
- `git pull` → `1 file changed, 19 insertions(+), 4 deletions(-)` in `Dish.php`. ✅
- `GET /api/menu` geeft nu `"is_available": true` in plaats van `1`. ✅

**Geleerd**
- Een **branch** is een aparte versie van het project. Met `git pull` haal je alleen de nieuwste versie van je **eigen** branch op.
- Een **merge conflict** ontstaat als twee mensen hetzelfde stuk code aanpassen. Je moet per stuk kiezen welke versie je houdt en de tekens `<<<<<<<`, `=======` en `>>>>>>>` weghalen. Controleer dat **voordat** je commit.
- Met een **Pull Request** wordt code eerst **gecontroleerd** voordat hij in `main` komt. GitHub laat je je **eigen** PR niet goedkeuren: een ander moet reviewen.
- Code delen gaat **altijd via Git**, nooit door bestanden te kopiëren.

---

### Stap 17 – API Resources: zelf kiezen wat in de JSON staat (3 december)
**Gedaan**
- `php artisan make:resource DishResource`: per gerecht alleen `id`, `name`, `description`, `price`, `is_available` en de **namen** van de allergenen (`$this->allergens->pluck('name')`).
- `php artisan make:resource CategoryResource`: per categorie `id`, `name` en de gerechten via `DishResource::collection($this->dishes)`.
- `MenuController@index` geeft nu terug:
  `CategoryResource::collection(Category::with('dishes.allergens')->orderBy('sort_order')->get())`

**Getest**
- `http://127.0.0.1:8000/api/menu` geeft de 4 categorieën met hun gerechten. ✅
- `created_at`, `updated_at`, `category_id` en `pivot` staan **niet** meer in de JSON. ✅
- Allergenen zijn een simpele lijst met namen, bijvoorbeeld `["Gluten", "Selderij"]`. ✅
- `is_available` is `true` (door de casts uit PR #1). ✅
- Alles staat in een `data`-veld. ✅

**Fouten onderweg (en wat ik ervan leerde)**
- `$this->dishes` in de **controller** gaf de fout *"Undefined property"*. In een **Resource** is `$this` het model (de categorie), maar in een **controller** is `$this` de controller zelf.
- Een regel die iets ophaalt maar de uitkomst nergens gebruikt, doet niets. Alles moet in **één** `return`.
- Fout *"No connection could be made ... 3306"*: MySQL in MAMP stond uit. Eerst MAMP starten, dan testen.

**Waarom zo?**
- Met een Resource bepalen **wij** welke velden naar buiten gaan. Minder data is overzichtelijker voor de frontend en **veiliger**: zo stuur je nooit per ongeluk gevoelige kolommen mee (zoals een wachtwoord-hash in `users`).
- `::collection()` gebruik je voor een **lijst**, `new ...Resource()` voor **één** model.

---

### Stap 18 – Inloggen voor personeel (Luoxi) samengevoegd (8 december)
**Gedaan (door Luoxi, op branch `feature/auth`)**
- `AuthController` met `login`, `logout` en `me`, met **Laravel Sanctum** (tokens).
- `LoginRequest`: validatie van e-mail en wachtwoord.
- `EnsureUserHasRole`-middleware en `User::hasRole()`, om straks routes per rol af te schermen.
- `StaffUserSeeder` met 3 testaccounts: `beheerder@example.com`, `keuken@example.com`, `bediening@example.com` (wachtwoord `password`, **alleen voor testen**).

**Gedaan (door Beam)**
- De code gereviewd en met `git merge origin/feature/auth` samengevoegd in `main`, daarna gepusht.

**Getest**
- `php artisan migrate:fresh --seed` → ook `StaffUserSeeder ... DONE`. ✅
- `php artisan route:list --path=api` → `api/login`, `api/logout`, `api/me`, `api/menu`. ✅
- Inloggen als keuken met het goede wachtwoord → **200**, rol `keuken` en een token. ✅
- Inloggen met een fout wachtwoord → **422** *"Onjuiste inloggegevens."* ✅
- `/api/me` zonder token → **401** (geen toegang). ✅

**Waarom zo? (beveiliging)**
- Wachtwoorden worden gecontroleerd met `Hash::check`: ze staan **gehasht** in de database.
- De foutmelding is altijd hetzelfde, zodat een aanvaller niet kan zien of een e-mailadres bestaat.
- `throttle:5,1`: maximaal 5 inlogpogingen per minuut, tegen het raden van wachtwoorden.
- Er gaan alleen veilige velden terug (`id`, `name`, `email`, `role`), nooit het wachtwoord.

**Geleerd (Git)**
- Een merge kan ook in de terminal: `git fetch origin` en `git merge origin/feature/auth`.
- Opent Git de editor **vim**? Opslaan en afsluiten met `Esc` en daarna `:wq`. Of voorkom het met `git commit --no-edit`.

---

### Stap 19 – `GET /api/tables/{qr_token}`: welke tafel hoort bij de QR-code? (8 december)
**Gedaan**
- `php artisan make:controller TableController` met de methode `show(string $qrToken)`:
  ```php
  $table = RestaurantTable::where('qr_token', $qrToken)
      ->where('is_active', true)
      ->firstOrFail();
  ```
  en een JSON-antwoord met alleen `id` en `number` in `data`.
- Route: `Route::get('/tables/{qrToken}', [TableController::class, 'show']);`

**Getest**
- Met de echte code van tafel 1 → `{"data":{"id":1,"number":1}}`. ✅
- Met één letter veranderd → **404**. ✅
- Zonder code (`/api/tables/`) → *"route could not be found"*. ✅

**Fouten onderweg (en wat ik ervan leerde)**
- `'id' => $table->id.` met een **punt** in plaats van een komma, en `'number'->` in plaats van `'number' =>`. PHP gaf **geen** syntax-fout, maar de JSON miste `number`. Daarom moet je altijd het **resultaat** testen, niet alleen of de code start.

**Waarom zo?**
- `firstOrFail()` geeft netjes een **404** als er geen tafel is. Met `first()` krijg je `null` en daarna een crash (500).
- `where('is_active', true)`: een uitgezette tafel kan niet bestellen.
- De `qr_token` sturen we **niet** terug, en ook geen datums: alleen wat de frontend nodig heeft.

---

### Stap 20 – `POST /api/orders`: een bestelling opslaan (8–9 december)
**Gedaan**
- `php artisan make:request StoreOrderRequest` met de validatieregels:
  ```php
  'qr_token' => ['required', 'string', 'exists:restaurant_tables,qr_token'],
  'items' => ['required', 'array', 'min:1'],
  'items.*.dish_id' => ['required', 'integer', 'exists:dishes,id'],
  'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
  'items.*.note' => ['nullable', 'string', 'max:255'],
  ```
  en `authorize()` op `true` (een gast hoeft niet in te loggen).
- `php artisan make:controller OrderController` met de methode `store`:
  1. tafel opzoeken met de `qr_token` (`firstOrFail`)
  2. in een `DB::transaction` een `Order` maken met status `nieuw`
  3. per item het gerecht opzoeken; uitverkocht → `abort(422, "... is uitverkocht.")`
  4. een `OrderItem` maken met `unit_price` **uit de database**
  5. het totaal uitrekenen en opslaan
  6. antwoord **201** met `id`, `table_number`, `status` en `total_price`
- Route: `Route::post('/orders', [OrderController::class, 'store'])->middleware('throttle:10,1');`

**Voorbeeld van wat React stuurt**
```json
{
  "qr_token": "N5p7ZOxDHAsOypKdoxqmLN1NUl1EvQb9",
  "items": [
    { "dish_id": 3, "quantity": 2, "note": "zonder ui" },
    { "dish_id": 8, "quantity": 1 }
  ]
}
```

**Getest**
| Test | Verwacht | Resultaat |
|---|---|---|
| 2× Pizza (zonder ui) + 1× Cola voor tafel 1 | 201, totaal € 28,00 | ✅ 201, in de database: status `nieuw`, totaal 28.00, 2 regels, opmerking *zonder ui* |
| Hacker stuurt zelf `unit_price: 0.01` en `total_price: 0.01` | wordt genegeerd | ✅ totaal 12.50 (prijs uit de database) |
| `quantity: -5` | 422 | ✅ *"must be at least 1"* |
| Onbekende `qr_token` | 422 | ✅ *"The selected qr token is invalid"* |
| Lege `items` | 422 | ✅ *"The items field is required"* |
| Cola uitverkocht, bestelling Pizza + Cola | 422 en **geen** order | ✅ *"Cola is uitverkocht."* en 0 orders erbij |

Daarna zijn alle testorders weer verwijderd.

**Waarom zo? (beveiliging)**
- **Validatie in de backend**: iedereen kan de API ook zonder React aanroepen (bijvoorbeeld met Postman). De backend is de plek waar **alle** verzoeken langs moeten.
- **Prijs uit de database**: `validated()` gooit velden weg die niet in de regels staan, en de prijs nemen we nooit van de browser aan.
- **`DB::transaction`**: alles of niets. Is één gerecht uitverkocht, dan wordt de hele bestelling teruggedraaid, zodat er nooit een halve bestelling in de keuken komt.
- **`throttle:10,1`**: maximaal 10 bestellingen per minuut, tegen spam.

---

### Stap 21 – `GET /api/orders`: open bestellingen voor de keuken (9 december)
**Gedaan**
- `php artisan make:resource OrderResource`: per bestelling `id`, `table_number`, `status`, `total_price`, `created_at` en `items` (naam, aantal, opmerking, allergenen).
- `OrderController@index`:
  ```php
  Order::with(['restaurantTable', 'orderItems.dish.allergens'])
      ->where('status', '!=', 'uitgeserveerd')
      ->orderBy('created_at')
      ->get();
  ```
- Route **binnen** `auth:sanctum` én binnen `role:keuken,bediening,beheerder`.

**Getest**
- Zonder token → **401**. ✅ Een gast kan de bestellingen van andere tafels niet zien.
- Ingelogd als `keuken@example.com` → **200** met bestelling 4: tafel 1, status `nieuw`, *2× Pizza Margherita, zonder ui, Gluten en Melk*. ✅

**Fouten onderweg (en wat ik ervan leerde)**
- De `role`-groep stond eerst **buiten** de `auth:sanctum`-groep. Dan controleert niemand de token, weet Laravel niet wie je bent, en krijgt **iedereen** 403 (ook de keuken). Eerst **inloggen** controleren, dan de **rol**: de groepen moeten **in elkaar**.

**Waarom zo?**
- Twee controles: `auth:sanctum` (ingelogd? anders 401) en `role:...` (juiste rol? anders 403).

**Zelf testen in PowerShell (tweede terminal, server draait)**
```powershell
$login = Invoke-RestMethod -Method Post -Uri http://127.0.0.1:8000/api/login -ContentType "application/json" -Body '{"email":"keuken@example.com","password":"password"}'
(Invoke-RestMethod -Uri http://127.0.0.1:8000/api/orders -Headers @{ Authorization = "Bearer $($login.token)"; Accept = "application/json" }).data
```
- `with(...)` haalt alle relaties in één keer op, in plaats van een extra query per bestelling.
- De oudste bestelling staat bovenaan (US-07), en het keukenscherm uit de mockup toont allergenen en opmerkingen per gerecht.

---

### Stap 22 – `PATCH /api/orders/{order}`: status aanpassen (9 december)
**Gedaan**
- `OrderController@updateStatus(Request $request, Order $order)`:
  ```php
  $validated = $request->validate([
      'status' => ['required', Rule::in(['nieuw', 'in_bereiding', 'klaar', 'uitgeserveerd'])],
  ]);
  $order->update(['status' => $validated['status']]);
  return new OrderResource($order->load(['restaurantTable', 'orderItems.dish.allergens']));
  ```
- Route binnen de `role`-groep: `Route::patch('/orders/{order}', [OrderController::class, 'updateStatus']);`

**Getest**
| Test | Verwacht | Resultaat |
|---|---|---|
| Keuken zet bestelling op `in_bereiding` | 200 | ✅ 200, status `in_bereiding` |
| Status `lekker` | 422 | ✅ 422 |
| Bestelling 999 (bestaat niet) | 404 | ✅ 404 |
| Zonder token | 401 | ✅ 401 |

**Fouten onderweg (en wat ik ervan leerde)**
- Eerst getest voordat de code er stond → overal **404**. Controleer met `php artisan route:list` of een route bestaat.

**Waarom zo?**
- **Route model binding**: door `{order}` in de route en `Order $order` in de functie zoekt Laravel zelf de bestelling. Bestaat hij niet, dan volgt automatisch een 404.
- **`Rule::in`**: de database heeft al een `enum`, maar zonder controle in PHP zou een foute status een database-fout (500) geven. Nu krijgt de gebruiker een nette **422** met uitleg.
- `new OrderResource(...)` voor **één** bestelling, `OrderResource::collection(...)` voor een **lijst**.

**Zelf testen in PowerShell**
```powershell
(Invoke-RestMethod -Method Patch -Uri http://127.0.0.1:8000/api/orders/4 -ContentType "application/json" -Body '{"status":"in_bereiding"}' -Headers @{ Authorization = "Bearer $($login.token)"; Accept = "application/json" }).data
```

---

### Stap 23 – `PATCH /api/dishes/{dish}`: gerecht op uitverkocht (9 december)
**Gedaan**
- `php artisan make:controller DishController` met `updateAvailability(Request $request, Dish $dish)`:
  ```php
  $validated = $request->validate(['is_available' => ['required', 'boolean']]);
  $dish->update(['is_available' => $validated['is_available']]);
  return new DishResource($dish->load('allergens'));
  ```
- Route binnen `auth:sanctum` + `role:keuken,bediening,beheerder`:
  `Route::patch('/dishes/{dish}', [DishController::class, 'updateAvailability']);`

**Getest (door Beam, in PowerShell)**
| Test | Resultaat |
|---|---|
| `route:list` | ✅ 9 routes, met `PATCH api/dishes/{dish}` |
| Cola (id 8) op `is_available: false` | ✅ `is_available : False` |
| Als gast Cola bestellen | ✅ **422**: de controle uit stap 20 (*"Cola is uitverkocht"*) werkt samen met dit endpoint |
| Cola weer op `is_available: true` | ✅ `is_available : True` |

**Waarom zo?**
- Alleen ingelogd personeel mag dit. Anders kan iedereen met een telefoon het hele menu op uitverkocht zetten.
- Dezelfde opbouw als stap 22: route model binding, korte validatie (`boolean`), en de bestaande `DishResource` als antwoord.
- Dit is de schakelaar **Beschikbaar / Uitverkocht** uit de admin-mockup (US-10).

**Fout gevonden en opgelost (9 december)**
- De route `PATCH /dishes/{dish}` stond eerst **ook buiten** de beveiligde groep. Daardoor kon iedereen, zonder in te loggen, gerechten op uitverkocht zetten. De open regel is verwijderd. Getest: zonder token → **401**. ✅
- **Les:** test een beveiligd endpoint altijd **ook zonder token**.

---

### Stap 24 – QR-code per tafel (9 december)
**Gedaan**
- Pakket geïnstalleerd: `composer require chillerlan/php-qrcode` (versie 6).
- Instelling voor het adres van de frontend:
  - `.env` en `.env.example`: `FRONTEND_URL=http://localhost:5173`
  - `config/app.php`: `'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),`
- `TableController@qr(RestaurantTable $table)`: maakt een QR-code (SVG) met de link `FRONTEND_URL/tafel/{qr_token}`.
- Route alleen voor de beheerder: `role:beheerder` → `GET /api/tables/{table}/qr`.
- In `bootstrap/app.php`: `$middleware->redirectGuestsTo(fn () => null);`

**Getest**
| Test | Resultaat |
|---|---|
| Zonder token | ✅ **401** `{"message":"Unauthenticated."}` |
| Als beheerder | ✅ **200**, `Content-Type: image/svg+xml` (een QR-code) |
| Als keuken | ✅ **403** (alleen de beheerder mag QR-codes downloaden) |

**Fouten onderweg (en wat ik ervan leerde)**
- Eerst gaf de QR-route een **500** (*"Route [login] not defined"*). Er werd geen geldige token meegestuurd, en Laravel probeerde naar een **inlogpagina** te sturen die in een API niet bestaat. Met `redirectGuestsTo(fn () => null)` krijg je nu een nette **401**.
- Bij het plakken in `bootstrap/app.php` raakte het blok `withExceptions` kwijt. Dat blok zorgt dat API-fouten als JSON terugkomen. Les: plak alleen de regel die erbij moet.

**Waarom zo?**
- In de QR-code staat de **geheime `qr_token`** en niet het tafelnummer. Zo kan niemand thuis een link voor een andere tafel raden.
- Het adres van de frontend staat in `.env`, omdat het op een echte server anders is dan `localhost:5173`.
- SVG blijft scherp, hoe groot je de QR-code ook print.

**Zelf testen in PowerShell**
```powershell
$admin = Invoke-RestMethod -Method Post -Uri http://127.0.0.1:8000/api/login -ContentType "application/json" -Body '{"email":"beheerder@example.com","password":"password"}'
Invoke-WebRequest -Uri http://127.0.0.1:8000/api/tables/1/qr -Headers @{ Authorization = "Bearer $($admin.token)" } -OutFile tafel1.svg
```
Open `tafel1.svg` in de browser en scan hem met een telefoon. Verwijder het bestand daarna weer.

---

### Stap 25 – Realtime keuken met Laravel Reverb (9 december)
**Gedaan**
- `php artisan install:broadcasting` → gekozen voor **Reverb**, Node-pakketten **niet** in de backend (die horen in de frontend).
  Daardoor kwamen `config/reverb.php`, `config/broadcasting.php`, `routes/channels.php` en de `REVERB_...`-instellingen in `.env`.
- `php artisan make:event OrderChanged`: een event dat **meteen** (`ShouldBroadcastNow`) wordt uitgezonden op het openbare kanaal **`kitchen`**, met de naam **`order.changed`**, en **alleen** `id` en `status` meestuurt.
- In `OrderController` wordt het event afgevuurd:
  - in `store`, **na** de transaction (nieuwe bestelling)
  - in `updateStatus`, **na** het opslaan (nieuwe status)
  ```php
  rescue(fn () => OrderChanged::dispatch($order));
  ```

**Getest**
- Bestelling geplaatst via PowerShell → **201** (bestelling 6). ✅
- Met een klein WebSocket-script meegeluisterd op het kanaal `kitchen` en een statuswijziging gedaan → ontvangen:
  `order.changed {"id":6,"status":"in_bereiding"}` ✅
- Geen fouten in `storage/logs/laravel.log`. ✅

**Waarom zo?**
- **Veilig:** het kanaal is openbaar, maar er gaat alleen een `id` en een `status` over. De keuken haalt de details daarna op met `GET /api/orders`, **met** token. Een buitenstaander die meeluistert, ziet dus geen bestellingen of opmerkingen.
- **Na** het opslaan uitzenden: anders krijgt de keuken een seintje over een bestelling die (nog) niet bestaat, of over de oude status.
- **`rescue(...)`**: staat Reverb uit, dan gaat het bestellen gewoon door. Bestellen is belangrijker dan het seintje.

**Starten**
Naast `php artisan serve` moet ook Reverb draaien (in een eigen terminal):
```bash
php artisan reverb:start --debug
```

---

### Stap 26 – Betalen met Stripe (testmodus) (9 december)
**Keuze:** de opdracht laat Mollie of Stripe toe. Het team koos **Stripe**, met **Stripe Checkout**: Stripe toont zelf de betaalpagina, dus wij zien en bewaren nooit kaartgegevens.

**Gedaan**
- Stripe-account in **testmodus** (Sandbox) aangemaakt.
- `composer require stripe/stripe-php`
- Sleutels in `.env` (`STRIPE_SECRET`, `STRIPE_KEY`); in `.env.example` alleen de **lege** namen. In `config/services.php` een blok `'stripe'`.
- `PaymentController@checkout(Request, Order)`:
  - controleert de `qr_token` van de tafel (anders 403) en of de bestelling al betaald is (dan 422)
  - maakt bij Stripe een Checkout Session met de bestelregels (bedragen in **centen**, uit de database)
  - `success_url` → `FRONTEND_URL/betaald?session_id={CHECKOUT_SESSION_ID}`, `cancel_url` → terug naar het menu van de tafel
  - slaat een `Payment` op met status `open`
- `PaymentController@verify(Request)`: zoekt de betaling op `session_id`, vraagt **aan Stripe** of hij `paid` is, en zet hem dan op `betaald`.
- Routes buiten `auth:sanctum` (de gast betaalt), met `throttle:10,1` op checkout.

**Getest**
| Test | Resultaat |
|---|---|
| Checkout met verkeerde `qr_token` | ✅ 403 *"Deze bestelling hoort niet bij jouw tafel."* |
| Checkout voor bestelling 999 | ✅ 404 |
| Checkout met de goede `qr_token` | ✅ link naar de betaalpagina van Stripe (Sandbox), met *Tomatensoep € 6,50* |
| Verify **vóór** het betalen | ✅ `open` (Stripe: `unpaid`) |
| Betaald met testkaart `4242 4242 4242 4242` | ✅ Stripe stuurt terug naar `localhost:5173/betaald?session_id=...` |
| Verify **na** het betalen | ✅ `{"order_id":6,"status":"betaald","amount":"6.50"}` |
| Nog een keer betalen voor dezelfde bestelling | ✅ 422 *"Deze bestelling is al betaald."* |

**Fouten onderweg (en wat ik ervan leerde)**
- De checkout-route stond eerst **binnen** `auth:sanctum`. Dan kan een gast (die niet inlogt) nooit betalen. Gast-routes staan **buiten** de groep en worden beveiligd met de `qr_token`.
- Mijn echte sleutels stonden eerst ook in `.env.example`. Dat bestand gaat naar GitHub, dus daar mogen alleen **lege** waarden in. Dit is gezien en opgelost vóór de commit.
- Een geheime sleutel deel je nooit in een chat of op een screenshot. Gebeurt dat toch, dan **rol** je de sleutel in het Stripe-dashboard.
- Alleen de betaalpagina **openen** is niet genoeg: je moet echt op **Pay** klikken.

**Waarom zo? (beveiliging)**
- We vertrouwen **niet** op de browser: iedereen kan zelf `/betaald?session_id=...` openen. Alleen het antwoord van **Stripe** telt.
- De bedragen komen uit `order_items` in onze database, nooit uit de frontend.
- De secret key staat alleen in `.env` en wordt gelezen met `config('services.stripe.secret')`.

---

### Stap 27 – Automatische tests met Pest (9 december)
**Gedaan**
- In `tests/Pest.php` staat `->use(RefreshDatabase::class)`: elke test begint met een **schone** test-database. De tests gebruiken SQLite in het geheugen (`phpunit.xml`), dus de echte MySQL-database blijft onaangeraakt.
- 4 testbestanden in `tests/Feature`, met `beforeEach` (seeden en klaarzetten) en `Sanctum::actingAs(...)` (doen alsof iemand ingelogd is).

| Bestand | Wat wordt getest |
|---|---|
| `MenuTest` | 4 categorieën in de goede volgorde; allergenen bij een gerecht |
| `OrderTest` | bestellen werkt en de prijs komt uit de database (nepprijs genegeerd); negatief aantal → 422; onbekende tafel → 422; uitverkocht → 422 **en geen halve bestelling** |
| `StaffTest` | gast zonder login → 401; keuken ziet bestellingen met allergenen; status aanpassen (onbekende status → 422); gast kan niets op uitverkocht zetten → 401; keuken wel; QR-code: keuken → 403, beheerder → 200 + SVG |
| `PaymentTest` | andere tafel betaalt → 403; al betaald → 422; onbekende `session_id` → 404; al betaald → `betaald` zonder Stripe te vragen |

**Getest**
- `php artisan test` → ✅ **18 passed (44 assertions)** in minder dan 1 seconde.

**Fouten onderweg (en wat ik ervan leerde)**
- In `tests/Pest.php` stond het blok `pest()->extend(...)` per ongeluk **twee keer** → fout *"Test case can not be used ... already uses the test case"*. Bij aanpassen verander je de bestaande regel, je typt er geen kopie bij.
- `make:test` twee keer draaien geeft *"Test already exists"*: dat is geen probleem, het bestand is er al.

**Waarom zo?**
- Een test heeft altijd 2 stappen: **doen** (verzoek sturen) en **controleren** (`assert...`).
- **401** = de server weet niet wie je bent (authenticatie). **403** = de server weet wie je bent, maar je mag het niet (autorisatie).
- Een echte Stripe-betaling testen we niet automatisch: daarvoor moet een mens op *Pay* klikken en is internet nodig. We testen wel alle **beveiligingschecks** die vóór Stripe gebeuren. De echte betaling is met de hand getest (stap 26).
- Deze tests zijn het bewijs voor het **testplan** (Marouf).

---

### Stap 28 – Lijst met tafels voor de beheerder (10 december)
**Gedaan**
- `TableController@index`: `RestaurantTable::orderBy('number')->get(['id', 'number'])` in een `data`-wrapper.
- Route `GET /api/tables` in de groep `role:beheerder`.
- Pest-test in `StaffTest`: keuken → 403, beheerder → 10 tafels, en **geen** `qr_token` in het antwoord (`assertJsonMissingPath`).

**Getest**
- `php artisan test` → ✅ **19 passed (49 assertions)**.

**Waarom zo?**
- De `qr_token` is geheim: wie hem heeft, kan voor die tafel bestellen en betalen. Hij staat alleen in de QR-afbeelding.
- `GET /tables` en `GET /tables/{qrToken}` botsen niet: de eerste heeft geen extra stuk in de URL.
- Methodes in een class zijn standaard `public`, maar we schrijven `public` er toch voor: dat is duidelijker.

### Stap 29 – Inloggen met cookies, deel 1: instellingen (23 december)
**Gedaan**
- `bootstrap/app.php`: `$middleware->statefulApi()`, zodat de API ook cookies en sessies accepteert.
- `bootstrap/app.php`: `validateCsrfTokens(except: [...])` voor de twee gastroutes `api/orders` en `api/orders/*/checkout`.
- `config/cors.php` gemaakt met `php artisan config:publish cors`: alleen `FRONTEND_URL` is toegestaan en `supports_credentials` staat op `true`.
- `.env`: `SANCTUM_STATEFUL_DOMAINS=localhost:5173` (zonder `http://`).

**Getest**
- `php artisan test` → ✅ **19 passed (49 assertions)**.
- Bestellen als gast in de browser → ✅ werkt, geen fout 419.
- Inloggen als keuken → ❌ fout 419 (CSRF token mismatch). Dat klopt op dit moment: de loginpagina stuurt de CSRF-code nog niet mee. Dat komt in de volgende delen.

**Fouten onderweg**
- `{order}` werkt niet in de lijst met uitzonderingen: daar moet `*` staan.
- In `SANCTUM_STATEFUL_DOMAINS` stond eerst `http://`: Sanctum wil alleen de naam en de poort.
- `npm run dev` stond aan in de map `backend` in plaats van `frontend`.

**Waarom zo?**
- JavaScript kan een `HttpOnly`-cookie niet lezen. Een token in `localStorage` wel, dus een cookie is veiliger.
- Gasten loggen niet in en hebben geen CSRF-code. Daarom slaan alleen hun twee routes de controle over.
- Met cookies mag `*` niet bij `allowed_origins`: we noemen precies één website.

---

### Stap 30 – Foutmeldingen van de validatie in het Nederlands (Luoxi, 15 december)
**Gedaan**
- `lang/nl/validation.php`: alle standaard foutmeldingen van Laravel vertaald naar het Nederlands.
- In hetzelfde bestand leesbare **veldnamen** (`attributes`): `items.*.quantity` heet in de melding `aantal`, `qr_token` heet `tafelcode`, enzovoort.
- Twee eigen meldingen (`custom`): een lege bestelling → *"Kies minimaal één gerecht."*, een onbekende tafel → *"Deze tafel bestaat niet. Scan de QR-code opnieuw."*
- De taal op Nederlands gezet: `APP_LOCALE=nl` in `.env.example`, standaard `nl` in `config/app.php`, en `APP_LOCALE=nl` in `phpunit.xml` zodat de tests altijd Nederlands gebruiken.
- Pest-tests in `ValidatieTest` (4 tests).

**Let op (iedereen in het team)**
- Zet in je **eigen** `.env` ook `APP_LOCALE=nl`. De `.env` staat niet op GitHub, dus die moet je zelf aanpassen.

**Getest**
- Lege bestelling → 422 met *"Tafelcode is verplicht."* en *"Kies minimaal één gerecht."* ✅
- Aantal 0 → *"Aantal moet minimaal 1 zijn."* ✅
- Inloggen zonder gegevens → *"E-mailadres is verplicht."* en *"Wachtwoord is verplicht."* ✅
- `php artisan test` → ✅ alle tests slagen, ook de oude: die controleren alleen **welk** veld fout is, niet de tekst.

**Waarom zo?**
- De meldingen komen direct bij de gast op het scherm. Een gast begrijpt *"Aantal moet minimaal 1 zijn."* beter dan *"The items.0.quantity field must be at least 1."*
- Met `:Attribute` (hoofdletter A) begint de melding met een hoofdletter.
- In de meldingen staat geen *de* of *het* voor de veldnaam (*"Aantal is ongeldig."*): zo klopt de zin voor elk woord.

---

### Stap 31 – Beveiliging controleren: SQL-injectie en XSS (Luoxi, 15 en 30 december)
**Gecontroleerd**

| Risico | Hoe het in onze code zit | Resultaat |
|---|---|---|
| **SQL-injectie** | Alle queries gaan via Eloquent (`where`, `firstOrFail`, route model binding). Nergens `DB::raw`, `whereRaw` of `DB::select` met eigen SQL. Eloquent gebruikt **prepared statements**: invoer wordt nooit als SQL uitgevoerd. | ✅ veilig |
| **XSS** | De backend stuurt alleen **JSON** (`Content-Type: application/json`), geen HTML. React zet tekst standaard veilig op het scherm. | ✅ veilig, **zolang** de frontend geen `dangerouslySetInnerHTML` gebruikt |
| **Mass assignment** | Alle models hebben `Fillable`. `role` staat **niet** in `Fillable` van `User`. Bij bestellen gebruiken we alleen `$request->validated()`. | ✅ veilig |
| **Prijs aanpassen** | De prijs komt altijd uit de database, nooit uit het verzoek (al getest in `OrderTest`). | ✅ veilig |
| **Brute force op inloggen** | `throttle:5,1`: maximaal 5 pogingen per minuut. | ✅ |
| **Te lange invoer** | Opmerking max. 255 tekens, aantal max. 20. | ✅ |
| **Andere websites (CORS)** | `config/cors.php` (stap 29): alleen `FRONTEND_URL` is toegestaan, geen `*`. | ✅ veilig |
| **CSRF** | Met cookies (stap 29) controleert Laravel de CSRF-code. Alleen `api/orders` en `api/orders/*/checkout` slaan die over: daar logt niemand in, en zonder de geheime `qr_token` van de tafel lukt het toch niet. | ✅ veilig |

**Pest-tests in `BeveiligingTest` (8 tests)**
- SQL-injectie in de tafelcode (URL en bestelling), in het gerecht-id en bij inloggen → geen tafel, geen toegang, en alle tabellen bestaan nog. ✅
- `<script>alert("xss")</script>` als opmerking → wordt als **gewone tekst** bewaard en als JSON teruggestuurd, niet uitgevoerd. ✅
- Opmerking van 256 tekens → 422. ✅
- Bij inloggen zelf `role: beheerder` meesturen → je blijft gewoon `keuken`. ✅
- Verzoek vanaf een andere website → die website krijgt **geen** toestemming van CORS, alleen `FRONTEND_URL`. ✅

**Getest**
- `php artisan test` → ✅ **31 passed**.

**Advies voor later (nog niet aangepast)**
- **Frontend (Safa):** gebruik nooit `dangerouslySetInnerHTML` voor opmerkingen of namen van gerechten.
- **Op een echte server:** `APP_DEBUG=false`, anders ziet een bezoeker bij een fout de code en instellingen.
- **Tokens van personeel** verlopen nu nooit (`'expiration' => null` in `config/sanctum.php`). Zodra het inloggen met cookies af is (stap 29 en verder), is dat geen probleem meer: een sessie verloopt na `SESSION_LIFETIME` minuten. Blijven we tokens gebruiken, stel dan bijvoorbeeld 12 uur in.
- Het kanaal `kitchen` is openbaar, maar stuurt alleen `id` en `status` (zie stap 25).

---

## Samenwerken met Git

1. **Altijd eerst** `git pull` voordat je begint met werken.
2. Werk aan een eigen onderdeel. Niet tegelijk met iemand anders in hetzelfde bestand.
3. Na elk stuk dat werkt: `git add .`, `git commit -m "..."` en `git push`.
4. Werk je op een eigen branch? Maak dan op GitHub een **Pull Request** naar `main`. Beam (Git-beheer) controleert de code en merget hem.
5. Na een merge conflict: conflict oplossen, zoeken op `<<<`, testen, en pas **daarna** committen.

---

## Git-geschiedenis

| Datum | Commit |
|---|---|
| 19-11 | first-commit |
| 20-11 | Migrations voor tafels, categorieën en allergenen |
| 20-11 | Migrations voor gerechten en allergenen-koppeltabel |
| 25-11 | Migrations voor bestellingen en bestelregels |
| 25-11 | Migration voor betalingen |
| 25-11 | Rol-kolom toegevoegd aan users |
| 25-11 | Relaties tussen models toegevoegd |
| 25-11 | Fillable in models, README en ERD-documenten |
| 25-11 | Seeder voor de 14 allergenen |
| 25-11 | Seeder voor categorieën |
| 25-11 | Seeder voor tafels |
| 26-11 | Seeder voor gerechten, teamwijziging en overstap naar React |
| 26-11 | Alle seeders in DatabaseSeeder en installatie-instructies bijgewerkt |
| 25-11 t/m 27-11 | (Luoxi, branch `feature/database`) Dish model: casts en relaties, merge conflict opgelost |
| 30-11 | API aangezet en eerste endpoint GET /api/menu |
| 30-11 | Merge pull request #1 van `feature/database` |
| 30-11 | README: pull request en samenwerken met Git |
| 03-12 | Resources maken, DishResource: velden voor de JSON gekozen |
| 03-12 | CategoryResource en MenuController gebruikt API Resources |
| 03-12 | (Luoxi, branch `feature/auth`) Inloggen voor personeel met Sanctum en rollen |
| 08-12 | Merge van `feature/auth` in `main` |

---

## Nog te doen

- [x] `Fillable` in alle models
- [x] Seeder voor de 14 allergenen
- [x] Seeder voor categorieën
- [x] Seeder voor tafels
- [x] Seeder voor gerechten (met allergenen)
- [x] Alle seeders samen in `DatabaseSeeder` en database schoon opbouwen
- [x] API aanzetten en eerste endpoint `GET /api/menu`
- [x] Velden in de JSON bepalen met API Resources
- [x] Inloggen voor personeel (Luoxi, `feature/auth`) reviewen en mergen
- [x] `GET /api/tables/{qr_token}`
- [x] `POST /api/orders` met validatie (FormRequest)
- [x] Keuken: `GET /api/orders` en `PATCH /api/orders/{id}` (alleen ingelogd personeel)
- [x] Gerecht op uitverkocht zetten: `PATCH /api/dishes/{id}`
- [x] Foutmeldingen van de validatie in het Nederlands
- [x] Inloggen voor personeel (Laravel Sanctum) en rechten per rol
- [x] QR-code per tafel
- [x] Realtime seintje voor de keuken (Reverb, kanaal `kitchen`)
- [ ] Keukenscherm in React dat luistert naar `order.changed`
- [x] Betalen met Stripe (testmodus)
- [x] Tests met Pest (31 tests)
- [x] Beveiliging controleren (SQL-injectie, XSS)
