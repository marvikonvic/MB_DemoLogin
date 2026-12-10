# MB_DemoLogin

![MB_DemoLogin - Magento 2 Admin Demo Login](docs/images/demo-login-banner-en.png)

[![Magento 2](https://img.shields.io/badge/Magento-2-EE672F)](https://github.com/magento/magento2)
[![PHP 8.3, 8.4, 8.5](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4)](https://github.com/magento/magento2/blob/2.4.9/composer.json)
[![Tested: Magento 2.4.9 (isolated checks)](https://img.shields.io/badge/Tested%20%28isolated%29-Magento%202.4.9-2E8540)](#3-features-and-compatibility)

[Srpski](README.sr.md) · **English**

Prefills the Magento Admin sign-in form on a demo installation with a configurable public demo account. Visitors still submit the standard Magento form.

- [3. Features and compatibility](#3-features-and-compatibility)
- [4. Installation](#4-installation)
- [7. Configuration and use](#7-configuration-and-use)
- [9. Demo](#9-demo)
- [12. License](#12-license)

## 3. Features and compatibility

### 3.1. For public Magento demos

The module fills empty fields and leaves existing input alone. Changing the username clears the prefilled password if it still matches the demo password.

The module uses a Magento Backend login layout, a view model, and a RequireJS component. See [Composer requirements](composer.json). The layout and field names were checked against Magento Open Source 2.4.9. PHP lint and isolated template and JavaScript checks passed. Installation and sign-in have yet to be verified on a live Magento instance.

The PHP badge shows the versions declared by [Magento Open Source 2.4.9](https://github.com/magento/magento2/blob/2.4.9/composer.json).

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

1. Create a dedicated public demo account in **System → Permissions → All Users** and assign a role with only the permissions visitors need.
2. In **Stores → Configuration → MB → Demo Login**, select **Default Config**. Access requires the **Demo Login Configuration** ACL permission. Keep configuration access off the public demo role.
3. Set **Enabled** to **Yes**, enter **Demo Username** and **Demo Password** to match the demo account, then click **Save Config**.
4. Open the Magento Admin sign-in page in a private browser window to verify autofill.

**Enabled** defaults to **Yes**. A fresh installation starts with empty credentials and leaves the form blank. Set **Enabled** to **No** to turn autofill off. If you change the username or password in **All Users**, update the same values here.

Magento masks the password field and stores its value encrypted in the database. Visitors can still read the demo password on the sign-in page because the browser needs it to fill in the form. Use only a password dedicated to the public demo account.

![Magento Admin Demo Login settings showing the Enabled, Demo Username, and masked Demo Password fields](docs/screenshots/demo-login-configuration.png)

### Upgrading from `env.php`

The existing `stagento_demo_login/password` setting continues to work with `demo_visitor` while both credential fields have never been saved and autofill is enabled. Once either credential field is saved in Magento Admin, a complete pair from the Admin settings is required. To migrate, save both values in Magento Admin, verify sign-in, then remove the old `stagento_demo_login` entry from `app/etc/env.php`.

## 9. Demo

[Open the Stagento demo Admin sign-in](https://demo.stagento.com/admin_hooi9oz/)

## 12. License

This module is licensed under the [GNU General Public License, version 3 or later](LICENSE) (`GPL-3.0-or-later`).
