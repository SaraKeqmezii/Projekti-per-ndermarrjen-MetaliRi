# Metali-Ri

## Përshkrimi i Projektit

Metali-Ri është një uebsajt për prezantimin dhe shitjen e mobiljeve nga metali dhe druri. Projekti mundëson shfaqjen e produkteve, kontaktin me klientët përmes WhatsApp, dhe një panel administrimi për menaxhimin e postimeve.

## Teknologjitë e Përdorura

- **PHP 8.x** - Backend
- **MySQL / MariaDB** - Databaza
- **Bootstrap 5.3** - Framework CSS
- **Bootstrap Icons** - Ikonat
- **HTML5 / CSS3** - Frontend
- **JavaScript** - Interaktiviteti
- **XAMPP** - Server lokal

## Udhëzimet për Instalim

1. Instaloni XAMPP
2. Kopjoni folderin `metalri` në `htdocs/bc10/`
3. Startoni Apache dhe MySQL nga XAMPP
4. Importoni databazën `metaliri.sql` në phpMyAdmin
5. Hapni në browser: `http://localhost/bc10/metalri/`

## Struktura e Folderave

```
metalri/
├── admin/              # Paneli i administrimit
│   ├── dashboard.php   # Menaxhimi i postimeve
│   ├── login.php       # Login për admin
│   └── logout.php      # Logout
├── assets/
│   ├── css/
│   │   └── style.css   # Stilet kryesore
│   ├── img/            # Imazhet statike
│   └── js/             # JavaScript
├── avatars/            # Fotografitë e profilit
├── includes/
│   ├── database.php    # Lidhja me databazën
│   ├── header.php      # Header i faqes
│   └── footer.php      # Footer i faqes
├── post_images/        # Fotografitë e produkteve
├── index.php           # Faqja kryesore
├── posts.php           # Lista e produkteve
├── post.php            # Detajet e produktit
├── about.php           # Rreth nesh
├── contact.php         # Kontakti
├── settings.php        # Konfigurimet
├── helpers.php         # Funksione ndihmëse
└── metaliri.sql        # Databaza SQL
```
