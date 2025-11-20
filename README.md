# Magento 2 Module Generator CLI

**Magento 2 Module Generator** is a simple PHP CLI script to quickly generate a Magento 2 module skeleton. It creates the folder structure, basic files, and optional admin configuration to help developers start building modules faster.

---

## **Features**

- Generate Magento 2 module skeleton under `app/code/Vendor/Module`
- Creates essential directories:
  - `etc`
  - `Block`
  - `Controller`
  - `view/frontend/templates`
  - `view/frontend/layout`
  - `view/frontend/web/css`
- Generates:
  - `registration.php`
  - `etc/module.xml`
  - Optional `etc/adminhtml/system.xml`
- Prints a summary of generated files

---

## **Requirements**

- PHP CLI installed
- Access to Magento 2 project folder
- Run script from the Magento root directory

---

## **Installation**

1. Place `module-generator.php` in your Magento 2 root folder.
2. Make the script executable:

```bash
chmod +x module-generator.php
```
