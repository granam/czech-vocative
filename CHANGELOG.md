# Changelog

## 3.1.0 (2026-12-16)

### Fixed
- Women's first names *Ljubov* (also *Liubov* and *Lyubov*), *Ninel* and *Asel* are recognized as women's and stay unchanged, instead of *Ljubove*, *Ninele* and *Asle*.
- *Yeva* becomes *Yevo* and *Vova* becomes *Vovo*, instead of staying unchanged.
- Men's last names like *Zelenskyj*, *Vysockij* and *Bilyj* stay unchanged, instead of *Zelenskyji*.
- Women's last names like *Zelenskaja*, *Sadovaja*, *Chmelnycka* and *Vysocka* stay unchanged, instead of *Zelenskajo*.
- Names ending with a letter of another script, such as Cyrillic, stay unchanged. They used to get a Latin *e* at the end.
- `isMale()` ignores spaces around the name. *Nováková* with a space at the end used to be a man.

## 3.0.0 (2026-12-16)

### Changed
- PHP 8.2 or newer is required. Composer installs version 2 on PHP 7.4 to 8.1.

The results are the same as in 2.2.1 and there is nothing to change in your code.

## 2.3.0 (2026-12-16)

### Fixed
- The same fixes as in 3.1.0, for PHP 7.4 and newer.

## 2.2.1 (2026-12-14)

### Fixed
- `vocative()` reports no deprecation on PHP 8.4 and newer.
- An empty or whitespace-only name returns `''` instead of `'E'`.

### Added
- A `LICENSE` file that names all copyright holders.

## 2.2.0 (2022-09-05)

### Changed
- PHP 7.4 or newer is required.

## 2.1.0 (2021-03-25)

### Changed
- PHP 7.3 or newer is required.
