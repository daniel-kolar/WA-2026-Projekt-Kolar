# TabStock — semestrální projekt

> *Guitars · Tabs · Community*

Jednoduchá webová aplikace v PHP, kde si přihlášení uživatelé mohou spravovat
své **kytary**, ukládat **tabulatury** oblíbených skladeb a psát **blogové
příspěvky** o koncertech. Pod každým příspěvkem se dají psát komentáře.

Projekt je postavený na vlastním lehkém MVC frameworku (žádný Composer, žádné
balíčky), backend je čistě **PHP 8.1+** s **PDO** proti **MySQL**, frontend
**HTML5 + CSS3** s **Bootstrap 5** přes CDN. Aplikace běží defaultně
v **tmavém režimu** (`data-bs-theme="dark"`).

---

## Požadavky

- **XAMPP** (verze s PHP 8.1 nebo novějším)
- Apache + MySQL/MariaDB (oboje součástí XAMPP)
- Webový prohlížeč (Chrome, Firefox, Edge — cokoli moderního)

V XAMPPu musí být zapnuté následující PHP rozšíření (defaultně jsou):
- `pdo_mysql`
- `mbstring`
- `fileinfo`
- `openssl` (kvůli `random_bytes` pro CSRF token a názvy souborů)

Apache musí mít zapnutý **mod_rewrite** (v XAMPPu defaultně zapnutý).

---

## Instalace krok za krokem

### 1) Umístění souborů

Projekt umísti do **`C:\xampp\htdocs\WA-2026-Projekt-Kolar\`** (případně do
jiné podsložky `htdocs`, ale úpravu URL si pak musíš domyslet).

Struktura by měla vypadat takto:

```
C:\xampp\htdocs\WA-2026-Projekt-Kolar\
├── app\
├── public\
├── sql\
└── README.md
```

### 2) Spuštění Apache a MySQL

Otevři **XAMPP Control Panel** a klikni **Start** u:
- **Apache**
- **MySQL**

Obě služby musí svítit zeleně.

### 3) Import databázového schématu

1. V prohlížeči otevři **http://localhost/phpmyadmin/**.
2. V horním menu klikni na **Importovat**.
3. **Vyber soubor** → najdi `sql\schema.sql` a otevři ho.
4. Vlevo dole klikni na **Importovat**.

Schema.sql sám vytvoří databázi `music_app` se správným charsetem
`utf8mb4_czech_ci`, vytvoří tabulky `users`, `guitars`, `tabs`, `posts`,
`comments` a nastaví všechny cizí klíče s `ON DELETE CASCADE`.

Hláška **„Import byl úspěšně dokončen"** v zeleném proužku znamená OK.

### 4) Import demo dat (seed)

1. V levém panelu phpMyAdmin klikni na databázi **`music_app`** (musí být
   zvýrazněná — to je důležité).
2. Záložka **Importovat** → vyber `sql\seed.sql` → **Importovat**.

Vloží to demo a admin účet a po několika ukázkových řádcích do každé tabulky.

> **Pokud už máš databázi naimportovanou ze starší verze** (bez `role`
> sloupce a admin účtu), nepotřebuješ re-import — stačí v phpMyAdmin
> spustit `sql\migration_admin.sql`. Ten přidá `role` sloupec a založí
> admin účet, aniž by smazal existující data.
>
> **Pro feature recenzí kytar** spusť ještě `sql\migration_reviews.sql` —
> přidá tabulku `guitar_reviews`. Bez ní bude detail kytary padat na chybu
> při dotazu na recenze.

**Demo přihlašovací údaje:**

| Role | Uživatelské jméno | Heslo |
| --- | --- | --- |
| Běžný uživatel | `demo` | `demo1234` |
| Administrátor | `admin` | `admin1234` |

Administrátor může upravovat a mazat **libovolné** kytary, taby, příspěvky
a komentáře v rámci moderace. Běžný uživatel může spravovat pouze svůj
vlastní obsah (plus mazat komentáře pod svým postem).

### 5) Konfigurace připojení k DB

Soubor [app/config/config.php](app/config/config.php) je už předvyplněný pro
typický XAMPP setup:

```php
'db' => [
    'host'    => 'localhost',
    'name'    => 'music_app',
    'user'    => 'root',
    'pass'    => '',           // root v XAMPPu má prázdné heslo
    'charset' => 'utf8mb4',
],
```

Pokud máš XAMPP s nastaveným heslem pro `root`, doplň ho do `pass`. Jinak
nic upravovat nemusíš.

### 6) Otevření aplikace

V prohlížeči navštiv:

**http://localhost/WA-2026-Projekt-Kolar/public/**

Měl bys vidět úvodní stránku s logem **TabStock**, hero blokem a třemi
sekcemi (Nejnovější příspěvky / Kytary / Taby) — vše v tmavém režimu.

### Výměna loga za vlastní

V repozitáři je vlastní SVG aproximace loga v [app/views/partials/logo-mark.php](app/views/partials/logo-mark.php).
Pokud chceš použít svůj originál (PNG/JPG), ulož ho např. do
`public/img/logo.png` a v [app/views/layouts/header.php](app/views/layouts/header.php)
a [app/views/home/index.php](app/views/home/index.php) nahraď include partialu
za `<img src="<?= $base ?>/img/logo.png" alt="TabStock" width="32" height="32">`
(v hero zvětši rozměry).

---

## Funkce

### Účet
- **Registrace** (validace unikátního jména a e-mailu, heslo min. 8 znaků,
  potvrzení hesla) — nové účty mají vždy roli `user`
- **Přihlášení** (`password_verify`, `session_regenerate_id` po loginu)
- **Odhlášení** (zničení session)
- **Role**: `user` (běžný) nebo `admin` (moderátor). Admin se nedá vytvořit
  z UI — musí ho povýšit někdo přímo v DB (`UPDATE users SET role='admin' …`).

### Kytary
- Veřejný seznam s vlastníkem (`/guitars`)
- Vlastní kytary po přihlášení (`/guitars/mine`)
- Detail s obrázkem (`/guitars/show/{id}`)
- Přidání s uploadem obrázku, editace a smazání jen pro vlastníka

### Recenze kytar
- Na detailu kytary může každý přihlášený uživatel přidat **recenzi**
  (text + hodnocení 1–10) — včetně vlastníka kytary.
- Každý uživatel má max. 1 recenzi na kytaru (`UNIQUE(user_id, guitar_id)`);
  pro novou musí starou smazat.
- Mazat může **autor recenze**, **vlastník kytary** (jako moderace) nebo **admin**.
- Detail kytary zobrazuje průměrné hodnocení a počet recenzí.

### Tabulatury
- Veřejný seznam + vlastní (`/tabs`, `/tabs/mine`)
- Detail s monospace zobrazením a tlačítkem **Zkopírovat tab** (vanilla JS
  + `navigator.clipboard`, fallback přes `execCommand`)
- CRUD jen pro vlastníka

### Blog
- Veřejný seznam, nejnovější nahoře, s počtem komentářů (`/posts`)
- Detail s textem, datem a místem události, sekcí komentářů
- CRUD jen pro autora

### Komentáře
- Přidávání pod každý post pro přihlášené (`POST /posts/comment/{id}`)
- Smazání může provést **autor komentáře** nebo **autor postu**
  (`POST /comments/delete/{id}`)

### Metronom
- Veřejná stránka `/metronome` — žádný backend, žádná DB.
- BPM 40–240, slider + ± nudge tlačítka + 5 italských tempových presetů.
- Zvuk se generuje přímo v prohlížeči přes **Web Audio API**
  (oscilátor + envelope, žádný audio soubor).
- Sample-accurate timing přes look-ahead scheduler (Chris Wilson pattern) —
  setInterval nedrifuje slyšitelně ani na vytíženém systému.
- Vizuální puls je synchronizovaný s audio clockem (`requestAnimationFrame`).
- Mezerník přepíná start / stop.

---

## Bezpečnost

- Všechny SQL dotazy přes **PDO prepared statements** (žádná konkatenace).
- `htmlspecialchars($s, ENT_QUOTES, 'UTF-8')` na veškerém výstupu uživatelských
  dat (přes `nl2br` u textů, které mají zachovávat zalomení).
- **CSRF token** v session, hidden field v každém POST formuláři, ověření
  přes `hash_equals` (timing-safe) v controllerech.
- **Validace uploadovaných souborů**:
  - whitelist MIME typů přes `finfo` (`image/jpeg`, `image/png`, `image/webp`),
  - max **2 MB**,
  - náhodný název přes `bin2hex(random_bytes(16))`,
  - `public/uploads/.htaccess` blokuje spouštění PHP a directory listing.
- **Autorizace** na každé akci `edit`/`delete` — porovnání
  `$_SESSION['user_id']` proti `user_id` v záznamu, jinak HTTP 403.
- `session.cookie_httponly = 1` a `session.use_strict_mode = 1` v bootstrapu.
- Stejná chybová hláška u špatného uživatele i špatného hesla (zabránění
  user enumeration).

---

## Struktura projektu

```
WA-2026-Projekt-Kolar/
├── app/
│   ├── config/
│   │   └── config.php          # konfigurace DB a uploadů
│   ├── core/
│   │   ├── App.php             # dispatch požadavku
│   │   ├── Controller.php      # base controller (view, flash, csrf, requireLogin)
│   │   ├── Database.php        # PDO singleton
│   │   ├── Model.php           # base model (poskytuje $this->db)
│   │   └── Router.php          # parsuje URL na controller/action/params
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── GuitarsController.php
│   │   ├── TabsController.php
│   │   ├── PostsController.php
│   │   └── CommentsController.php
│   ├── models/
│   │   ├── UserModel.php
│   │   ├── GuitarModel.php
│   │   ├── TabModel.php
│   │   ├── PostModel.php
│   │   └── CommentModel.php
│   └── views/
│       ├── layouts/            # header.php, footer.php
│       ├── home/, auth/, guitars/, tabs/, posts/
│       └── partials/
│           └── logo-mark.php   # inline SVG mark (guitar-in-circle)
├── public/                      # jediný vstupní bod, document-root v Apache
│   ├── index.php
│   ├── .htaccess                # rewrite všeho na index.php
│   ├── css/style.css
│   ├── js/app.js                # copy-to-clipboard
│   ├── img/                     # místo pro vlastní obrázky (např. logo.png)
│   └── uploads/
│       ├── .htaccess            # zákaz PHP + directory listing
│       └── guitars/             # uložené obrázky kytar
├── sql/
│   ├── schema.sql
│   └── seed.sql
└── README.md
```

---

## Konvence v kódu

- Jedna třída na soubor, název souboru = název třídy (PascalCase).
- Metody **camelCase**, sloupce DB **snake_case**.
- **Modely** = jen přístup k datům (žádná business logika).
- **Controllery** = logika + autorizace + flash + redirect.
- **Views** = jen výstup, žádné SQL ani business logika.

---

## URL konvence

`/{controller}/{action}/{id?}` — defaultně `controller = home`,
`action = index`. Příklady:

| URL | Význam |
| --- | --- |
| `/` | Domovská stránka |
| `/guitars` | Seznam všech kytar |
| `/guitars/show/3` | Detail kytary s ID 3 |
| `/guitars/edit/3` | Formulář pro úpravu kytary 3 (jen vlastník) |
| `/posts/comment/7` | POST endpoint na přidání komentáře k postu 7 |
| `/auth/login` | Přihlašovací formulář |

---

## Řešení častých problémů

**Při importu `seed.sql` vyhodí phpMyAdmin chybu `Table 'mysql.comments'
doesn't exist`** — zapomněl/a jsi před importem v levém panelu kliknout na
databázi `music_app`. Klikni na ni a import zopakuj.

**Stránka se otevře, ale linky vrací 404** — Apache nemá zapnutý
`mod_rewrite`, nebo `.htaccess` v `public/` se neaplikuje. Ve `httpd.conf`
musí být odkomentovaný `LoadModule rewrite_module modules/mod_rewrite.so`
a u `<Directory "C:/xampp/htdocs">` musí být `AllowOverride All`.

**Upload obrázku selže s chybovou hláškou o velikosti** — soubor je nad
2 MB. Buď ho zmenši, nebo v `app/config/config.php` zvyš `'max_bytes'`
(a případně i `upload_max_filesize` v `php.ini`).

**Při loginu hláška „Neplatné přihlašovací údaje" i pro správné heslo** —
seed se nenahrál správně. V phpMyAdmin zkontroluj, že v tabulce `users`
máš řádek `demo` s `password_hash` začínajícím `$2y$10$...`.

---

## Technologie

- PHP 8.1+ (vlastní lehký MVC, žádné frameworky)
- MySQL/MariaDB (XAMPP)
- PDO s prepared statements
- HTML5, CSS3
- Bootstrap 5 (CDN, jen základní komponenty)
- Vanilla JS (jen pro copy-to-clipboard)

Žádný Composer, žádné NPM, žádné build nástroje.
