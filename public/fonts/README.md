README — Fonts for the app

## Goal

This folder (`public/fonts/`) should contain the font files used by the application. Your layout currently declares `Gilroy` via `@font-face` rules in `resources/views/layouts/app.blade.php` and expects the following files:

-   public/fonts/Gilroy-Regular.woff2
-   public/fonts/Gilroy-Medium.woff2
-   public/fonts/Gilroy-Bold.woff2

## Important licensing note

Gilroy is a commercial font. I cannot provide or install Gilroy font files for you. If you own Gilroy you should upload the files into this folder yourself.

## How to add Gilroy (if you have the files locally)

1. Copy the three `.woff2` files into this folder. For example, in PowerShell:

    ```powershell
    Copy-Item "C:\path\to\Gilroy-Regular.woff2" "d:\Project\empmgmt\public\fonts\Gilroy-Regular.woff2"
    Copy-Item "C:\path\to\Gilroy-Medium.woff2" "d:\Project\empmgmt\public\fonts\Gilroy-Medium.woff2"
    Copy-Item "C:\path\to\Gilroy-Bold.woff2" "d:\Project\empmgmt\public\fonts\Gilroy-Bold.woff2"
    ```

2. Clear caches (optional):

    ```powershell
    composer dump-autoload
    php artisan optimize:clear
    ```

3. Reload the browser. The app should now use your Gilroy files.

## If you don't have Gilroy — alternatives

-   Use a free open-source font (e.g., Inter or Poppins) from Google Fonts. I can add those to the project automatically if you want.
-   Use the browser-served Google Fonts link in the layout instead of local files.

If you want me to install an open-source font into `public/fonts/` now, tell me which one (suggestion: `Inter`), and I will download and add the woff2 files and update the layout to reference them.

## Questions?

Reply with one of:

-   "I will upload Gilroy" — then upload files and I will confirm.
-   "Install Inter" — I will download Inter (open-source) and add it to `public/fonts/` and update layout.
-   "Use Google Fonts" — I will update layout to load a Google Fonts stylesheet instead of local files.
