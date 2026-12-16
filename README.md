[![Tests](https://github.com/granam/czech-vocative/actions/workflows/run-tests.yml/badge.svg)](https://github.com/granam/czech-vocative/actions/workflows/run-tests.yml)
[![License](https://poser.pugx.org/granam/czech-vocative/license)](https://packagist.org/packages/granam/czech-vocative)


## Credits
 - All credits belongs to the original [bigit/vokativ](https://bitbucket.org/bigit/vokativ.git) library author Petr Joachim.
 - This is just port to support higher versions of PHP (and to have atomatic tests on push).
 
 ---

# Vokativ

*Oslovte své uživatele správně!*


## Instalace

```bash
composer require granam/czech-vocative
```

Potřebuje PHP 8.2 nebo novější. Na PHP 7.4 až 8.1 nainstaluje Composer verzi 2.2, která nemá opravy jmen z verze 3.1 a novějších.

## Použití

```php
<?php
use Granam\CzechVocative\CzechName;
$name = new CzechName();
$name->vocative('Petr'); // 'Petře'
$name->vocative('Novák'); // 'Nováku'
$name->vocative('Jan Novák'); // 'Jan Nováku' - skloňuje se jen poslední slovo
$name->vocative(''); // ''
$name->vocative('Adriana');	// 'Adriano'
$name->vocative('Fialová');	// 'Fialová'
```

Funkce `vocative($name, $isWoman = null, $isLastName = null)` bere jako první argument vlastní jméno v 1. pádu jednotného čísla a vrátí ho vyskloňované v 5. pádu.
Upozorňujeme, že funkce nemusí fungovat správně pro jména cizího původu.

### Další volitelné argumenty jsou:

`$isWoman`

Použijte `true`, pokud si přejete zadané jméno skloňovat jako ženské.

Použijte `false`, pokud si přejete zadané jméno skloňovat jako mužské.

Ve výchozím případě `null` je pohlaví detekováno automaticky.

```php
<?php
use Granam\CzechVocative\CzechName;

$name = new CzechName();
$name->vocative('Michel'); // 'Micheli' - automaticky jako mužské
$name->vocative('Michel', false); // 'Micheli - výslovně mužské'
$name->vocative('Michel', true); // 'Michel - výslovně ženské'
```

`$isLastName`

Použijte `true`, pokud si přejete zadané jméno skloňovat jako příjmení.

Použijte `false`, pokud si přejete zadané jméno skloňovat jako křestní jméno.

Ve výchozím případě `null` je typ jména detekován automaticky.

Hodnota tohoto parametru ovlivňuje pouze skloňování ženských jmen.

```php
<?php
use Granam\CzechVocative\CzechName;

$name = new CzechName();
$name->vocative('Ivanova'); // 'Ivanova' - automaticky příjmení
$name->vocative('Ivanova', true, true); // 'Ivanova'
$name->vocative('Ivanova', true, false); // 'Ivanovo'
```

## Automatická detekce pohlaví

Knihovna **vokativ** poskytuje také jednoduchou funkci na detekci pohlaví podle křestního jména či příjmení.
Pro četnosti jmen v ČR podle [statistického úřadu](http://www.mvcr.cz/clanek/cetnost-jmen-a-prijmeni-722752.aspx)
funkce funguje správně v 99.7% případů.

```php
<?php
use Granam\CzechVocative\CzechName;

$name = new CzechName();
$name->isMale('Michal'); // true
$name->isMale('Novák'); // true
$name->isMale('Tereza'); // false
$name->isMale('Nováková'); // false
```

## Kudos

Tato knihovna vznikla jako reimplementace původní implementace Python knihovny Vokativ autora Michala Daniláka <https://github.com/Mimino666/vokativ/>.

## Vývoj

Testy běží v Dockeru na libovolné podporované verzi PHP, bez PHP na vašem stroji:

```bash
make ci             # vše, co běží v CI: make static + make test-all
make test PHP=8.4   # testy na jedné verzi PHP
make test-all       # testy na PHP 8.2 až 8.5
make static         # ECS, PHPStan a Rector (jen kontrola)
make ecs-fix        # opraví formátování kódu
```

Data přípon pocházejí z knihovny [vokativ](https://github.com/Mimino666/vokativ/) a znovu se stáhnou skriptem
`src/import/import_data.sh` (potřebuje `curl`, `python3` a `php`).
