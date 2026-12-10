# MB_DemoLogin

![MB_DemoLogin - Demo prijava za Magento 2 Admin](docs/images/demo-login-banner-sr.png)

[![Magento 2](https://img.shields.io/badge/Magento-2-EE672F)](https://github.com/magento/magento2)
[![PHP 8.3, 8.4, 8.5](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4)](https://github.com/magento/magento2/blob/2.4.9/composer.json)
[![Provereno: Magento 2.4.9 (izolovane provere)](https://img.shields.io/badge/Provereno%20%28izolovano%29-Magento%202.4.9-2E8540)](#3-funkcije-i-kompatibilnost)

**Srpski** · [English](README.md)

Popunjava formu za Magento Admin prijavu na demo instalaciji podešenim podacima javnog demo naloga. Posetioci se prijavljuju kroz standardnu Magento formu.

- [3. Funkcije i kompatibilnost](#3-funkcije-i-kompatibilnost)
- [4. Instalacija](#4-instalacija)
- [7. Konfiguracija i upotreba](#7-konfiguracija-i-upotreba)
- [9. Demo](#9-demo)
- [12. Licenca](#12-licenca)

## 3. Funkcije i kompatibilnost

### 3.1. Za javne Magento demo instalacije

Modul popunjava prazna polja i čuva postojeći unos. Kada korisnik promeni korisničko ime, modul briše popunjenu lozinku ako se još podudara sa demo lozinkom.

Modul koristi Magento Backend layout za prijavu, view model i RequireJS komponentu. Pogledaj [Composer zahteve](composer.json). Layout i nazivi polja provereni su prema Magento Open Source 2.4.9. PHP lint i izolovane provere šablona i JavaScript-a su prošli. Instalaciju i prijavu još treba proveriti na aktivnoj Magento instanci.

PHP bedž prikazuje verzije navedene u [Composer zahtevima za Magento Open Source 2.4.9](https://github.com/magento/magento2/blob/2.4.9/composer.json).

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

1. Napravi poseban javni demo nalog u **System → Permissions → All Users** i dodeli mu rolu samo sa dozvolama koje su potrebne posetiocima.
2. U **Stores → Configuration → MB → Demo Login** izaberi **Default Config**. Za pristup je potrebna ACL dozvola **Demo Login Configuration**. Javnoj demo roli nemoj dodeliti pristup konfiguraciji.
3. Postavi **Enabled** na **Yes**, upiši **Demo Username** i **Demo Password** tako da odgovaraju podacima demo naloga, pa klikni **Save Config**.
4. Otvori stranicu za prijavu u Magento Admin u privatnom prozoru pregledača da proveriš automatsko popunjavanje.

Podrazumevana vrednost opcije **Enabled** je **Yes**. Na novoj instalaciji podaci naloga su prazni, pa forma ostaje prazna. Postavi **Enabled** na **No** da isključiš automatsko popunjavanje. Ako promeniš korisničko ime ili lozinku u **All Users**, ažuriraj iste vrednosti i ovde.

Magento maskira polje za lozinku i čuva vrednost šifrovanu u bazi. Posetioci mogu da pročitaju demo lozinku na stranici za prijavu jer je pregledaču potrebna za popunjavanje forme. Koristi samo lozinku namenjenu javnom demo nalogu.

![Podešavanja za Demo Login u Magento Adminu sa poljima za uključivanje, korisničko ime i maskiranu lozinku](docs/screenshots/demo-login-configuration.png)

### Prelazak sa podešavanja u `env.php`

Postojeće podešavanje `stagento_demo_login/password` nastavlja da radi sa nalogom `demo_visitor` dok nijedno polje za podatke naloga nije sačuvano i automatsko popunjavanje je uključeno. Čim sačuvaš jedno od ta dva polja u Magento Adminu, automatsko popunjavanje zahteva oba podatka iz Admin podešavanja. Za prelazak sačuvaj obe vrednosti u Magento Adminu, proveri prijavu, pa ukloni stari unos `stagento_demo_login` iz `app/etc/env.php`.

## 9. Demo

[Otvori prijavu za Stagento demo Admin](https://demo.stagento.com/admin_hooi9oz/)

## 12. Licenca

Modul je dostupan pod [GNU Opštom javnom licencom, verzija 3 ili novija](LICENSE) (`GPL-3.0-or-later`).
