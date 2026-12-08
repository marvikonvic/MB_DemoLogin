# MB_DemoLogin

**Srpski** · [English](README.md)

Popunjava formu za Magento Admin prijavu na demo instalaciji podacima javnog naloga `demo_visitor`. Posetioci se prijavljuju kroz standardnu Magento formu.

- [3. Funkcije i kompatibilnost](#3-funkcije-i-kompatibilnost)
- [4. Instalacija](#4-instalacija)
- [7. Konfiguracija i upotreba](#7-konfiguracija-i-upotreba)

## 3. Funkcije i kompatibilnost

### 3.1. Za javne Magento demo instalacije

Modul popunjava prazna polja i čuva postojeći unos. Kada korisnik promeni korisničko ime, modul briše popunjenu lozinku ako se još podudara sa demo lozinkom.

Modul koristi Magento Backend layout za prijavu, view model i RequireJS komponentu. Pogledaj [Composer zahteve](composer.json). Layout i nazivi polja provereni su prema Magento Open Source 2.4.9. PHP lint i izolovane provere šablona i JavaScript-a su prošli. Instalaciju i prijavu još treba proveriti na aktivnoj Magento instanci.

## 4. Instalacija

Pokreni iz korenskog direktorijuma Magenta kao vlasnik Magento fajlova. Koristi GitHub nalog sa pristupom ovom repozitorijumu.

```bash
mkdir -p app/code/MB
git clone https://github.com/marvikonvic/MB_DemoLogin.git app/code/MB/DemoLogin
php bin/magento module:enable MB_DemoLogin
php bin/magento setup:upgrade
php bin/magento cache:clean
```

U produkcijskom režimu generiši statičke fajlove za Admin i jezike koje koristiš.

## 7. Konfiguracija i upotreba

Napravi Admin nalog `demo_visitor` sa zasebnom rolom koja daje samo predviđene demo dozvole. Dodaj sledeću stavku u niz u fajlu `app/etc/env.php`:

```php
'stagento_demo_login' => [
    'password' => 'OVDE_UPIŠI_JAVNU_DEMO_LOZINKU',
],
```

Pokreni `php bin/magento cache:clean config` i otvori Admin prijavu u privatnom prozoru. Modul radi tek kad uneseš lozinku. Posetioci mogu da pročitaju podešenu lozinku sa stranice, pa koristi posebnu demo lozinku i drži `app/etc/env.php` izvan kontrole verzija.
