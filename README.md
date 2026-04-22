# Equimanage
EquiManage Lite è un gestionale web semplice e leggero, con un interfaccia pulita e intuitiva, strutturato per gestire tutte le necessità di un maneggio: scadenze, contatti dei proprietari, contatti veterinari ecc..
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)
![No Dependencies](https://img.shields.io/badge/Zero%20Dependencies-✓-success)

equimanage-lite/
├── database/
│   └── equimanage.sql          # Schema e dati di esempio
├── includes/
│   ├── db.php                  # Connessione PDO
│   └── functions.php           # Funzioni utili (calcolo scadenze, età, etc.)
├── pages/
│   ├── dashboard.php           # Home con riepilogo
│   ├── cavalli.php             # Lista cavalli
│   ├── cavallo_scheda.php      # Scheda tecnica + CRUD
│   ├── proprietari.php         # Gestione proprietari
│   └── scadenze.php            # Gestione scadenze
├── assets/
│   └── style.css               # Stile personalizzato (NO Bootstrap)
├── index.php                   # Entry point
└── README.md                   # Questo file
