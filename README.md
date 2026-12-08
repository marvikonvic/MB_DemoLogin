# MB_DemoLogin

[Srpski](README.sr.md) · **English**

Prefills the Magento Admin sign-in form on a demo installation with the public `demo_visitor` account. Visitors still submit the standard Magento form.

- [3. Features and compatibility](#3-features-and-compatibility)
- [4. Installation](#4-installation)
- [7. Configuration and use](#7-configuration-and-use)

## 3. Features and compatibility

### 3.1. For public Magento demos

The module fills empty fields and leaves existing input alone. Changing the username clears the prefilled password if it still matches the demo password.

The module uses a Magento Backend login layout, a view model, and a RequireJS component. See [Composer requirements](composer.json). The layout and field names were checked against Magento Open Source 2.4.9. PHP lint and isolated template and JavaScript checks passed. Installation and sign-in have yet to be verified on a live Magento instance.

## 4. Installation

Run from the Magento root as the Magento file owner. Use a GitHub account with read access to this repository.

```bash
mkdir -p app/code/MB
git clone https://github.com/marvikonvic/MB_DemoLogin.git app/code/MB/DemoLogin
php bin/magento module:enable MB_DemoLogin
php bin/magento setup:upgrade
php bin/magento cache:clean
```

In production mode, deploy Admin static content for the locales in use.

## 7. Configuration and use

Create an Admin user named `demo_visitor` with a dedicated role that grants only the intended demo permissions. Add the following entry to the array in `app/etc/env.php`:

```php
'stagento_demo_login' => [
    'password' => 'REPLACE_WITH_THE_PUBLIC_DEMO_PASSWORD',
],
```

Run `php bin/magento cache:clean config` and open the Admin sign-in page in a private browser window. The module does nothing until a nonempty password is set. Visitors can read the configured password from the page, so use a dedicated demo password and keep `app/etc/env.php` outside version control.
