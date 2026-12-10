# Magento 2 Best Seller Extension

Free Magento 2 extension that lists your best-selling products on their own page and in a home page block, with a limit on how many products to show.

Download and details: https://store.qaisarsatti.com/download/magento-2-best-seller-extension/

## Installation

1. Copy the files of this repository to `app/code/QaisarSatti/BestSeller/` in your Magento 2 root.
2. Run:

```bash
bin/magento module:enable QaisarSatti_BestSeller
bin/magento setup:upgrade
bin/magento cache:flush
```

## Where the data comes from

Best sellers come from Magento's bestseller report, which Magento's cron refreshes every night. To update it straight away, go to **Reports > Statistics > Refresh Statistics** and refresh **Bestsellers**.

## Changelog

**1.0.2**
- Settings tab is now named "Qaisar Satti Extensions" (current Magento showed raw HTML).

**1.0.1**
- Products are now ranked by units sold, best seller first.
- Product names link to the product page.
- The **Show on Homepage** setting now works.
- The best seller page no longer breaks on invalid `limit` or `p` values in the URL, and returns 404 when the extension is disabled.
- Only shows products assigned to the current store.
- Clearer setting names.
- Tested on Magento 2.4.9 (Mage-OS 4.1) with PHP 8.3.

**1.0.0**
- First release.
