# WC Central Stock Manager

Lichtgewicht centraal voorraadbeheer voor WooCommerce. Beheer de voorraad van
eenvoudige, variabele en samengestelde producten vanuit één overzichtspagina.

## Installatie

1. Download de nieuwste `wccsm.zip` van de [releases-pagina](https://github.com/Ecomscene/wccsm/releases/latest).
2. WordPress-admin → Plugins → Nieuwe plugin → Plugin uploaden → kies de zip.
3. Activeer de plugin (WooCommerce moet actief zijn).

Vanaf dat moment verschijnen nieuwe versies automatisch onder
**Plugins → Updates**, dankzij de ingebouwde GitHub self-updater.

## Updaten / nieuwe release

De plugin werkt zichzelf bij via GitHub releases (`releases/latest`, 12u cache).
Een nieuwe versie uitbrengen:

1. Bump het versienummer op **drie** plekken (moeten gelijk zijn aan de tag):
   - `wccsm.php` header `Version:`
   - `wccsm.php` constante `WCCSM_VERSION`
   - `readme.txt` `Stable tag:`
2. Commit en push een tag `vX.Y.Z`:
   ```
   git add -A && git commit -m "Release vX.Y.Z"
   git push origin main
   git tag vX.Y.Z && git push origin vX.Y.Z
   ```

De GitHub Action (`.github/workflows/release.yml`) verifieert de versie,
bouwt `wccsm.zip` en publiceert een release met de zip als asset.

## Updater override

De updater wijst standaard naar `Ecomscene/wccsm`. Overschrijf indien nodig in
`wp-config.php`:

```php
define( 'WCCSM_GITHUB_REPO', 'Ecomscene/wccsm' );
```
