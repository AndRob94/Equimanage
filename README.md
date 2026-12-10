# EquiManage Lite 🐴

A lightweight web app to run an equestrian centre: horses, owners and every
recurring deadline (vaccines, farrier, dentist, deworming) in one place.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-5.7+-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)
![Zero dependencies](https://img.shields.io/badge/Dependencies-zero-success)

![Dashboard](docs/screenshots/dashboard.png)

## Features

- **Dashboard** with horses, owners and urgent deadlines at a glance
- **Horse records**: breed, sex, age (calculated), coat, microchip, weight,
  height, stable box and notes
- **Owners** with contact details; a horse can have more than one owner
- **Deadlines** with colour-coded status: overdue, within 7 days,
  within 30 days, on track
- One click to mark a deadline as completed
- Plain PHP + PDO with prepared statements, custom CSS, no frameworks

## Screenshots

| Horses | Horse record |
| --- | --- |
| ![Horses list](docs/screenshots/cavalli.png) | ![Horse record](docs/screenshots/scheda-cavallo.png) |

![Deadlines](docs/screenshots/scadenze.png)

## Getting started

Requirements: PHP 7.4+ with the `pdo_mysql` extension, MySQL 5.7+ or MariaDB.

```bash
# 1. Create the database with sample data
mysql -u root -p < equimanage_lite/database/equimanage.sql

# 2. Set your database credentials
#    edit equimanage_lite/includes/db.php

# 3. Start the app
php -S localhost:8000 -t equimanage_lite
```

Then open <http://localhost:8000>. With XAMPP/MAMP you can instead copy the
`equimanage_lite` folder into `htdocs` and import the SQL file from phpMyAdmin.

## Project structure

```text
equimanage_lite/
├── database/
│   └── equimanage.sql      # Schema and sample data
├── includes/
│   ├── db.php              # PDO connection
│   └── functions.php       # Helpers (deadlines, age, queries)
├── pages/
│   ├── dashboard.php       # Overview
│   ├── cavalli.php         # Horses list
│   ├── cavallo_scheda.php  # Horse record + create/edit
│   ├── proprietari.php     # Owners
│   └── scadenze.php        # Deadlines
├── assets/
│   └── style.css           # Custom styles (no Bootstrap)
└── index.php               # Entry point
```

---

## 🇮🇹 In breve

EquiManage Lite è un gestionale web leggero per maneggi: anagrafica dei
cavalli, proprietari e scadenze (vaccini, maniscalco, dentista,
sverminazioni) con evidenza di quelle scadute o imminenti. Scritto in PHP
puro con PDO e MySQL, senza dipendenze. Per installarlo segui i passaggi
della sezione *Getting started* qui sopra.

## License

[MIT](LICENSE) © Andrea Robbiani
