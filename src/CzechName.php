<?php

declare(strict_types=1);

namespace Granam\CzechVocative;

class CzechName
{
    /**
     * First names the imported suffixes get wrong. Whole names, as suffixes they would change Petrov or Kasel too.
     * Some are last names as well (Jan Asel, Jana Vova), so they count only as the first or the only word.
     */
    private const FIRST_NAMES = [
        'asel' => 'w',
        'liubov' => 'w',
        'ljubov' => 'w',
        'lyubov' => 'w',
        'ninel' => 'w',
        'vova' => 'm',
        'yeva' => 'w',
    ];

    /**
     * Additions to the imported suffixes, kept here because the import overwrites its files.
     * Plain -yj or -kij would change Kyj and Kij too, plain -cka Ruzicka (Růžička without diacritics).
     * The leading space means a whole word, because Bogoljubov is a man's last name.
     */
    private const ADDED_SUFFIXES = [
        'man_suffixes' => [
            'bilyj' => 'bilyj',
            'ckij' => 'ckij',
            'ckiy' => 'ckiy',
            'ckyj' => 'ckyj',
            'ornyj' => 'ornyj',
            'ovyj' => 'ovyj',
            'skij' => 'skij',
            'skiy' => 'skiy',
            'skyj' => 'skyj',
            'styj' => 'styj',
        ],
        'man_vs_woman_suffixes' => [
            ' liubov' => 'w',
            ' ljubov' => 'w',
            ' lyubov' => 'w',
            'bilaja' => 'w',
            'ckaja' => 'w',
            'elnycka' => 'w',
            'nastaja' => 'w',
            'olstaja' => 'w',
            'ovaja' => 'w',
            'skaja' => 'w',
            'vysocka' => 'w',
        ],
        'woman_first_vs_last_name_suffixes' => [
            'bilaja' => 'l',
            'ckaja' => 'l',
            'elnycka' => 'l',
            'olstaja' => 'l',
            'ovaja' => 'l',
            'skaja' => 'l',
            'vysocka' => 'l',
        ],
    ];

    /** @var array<string, string>|null */
    private ?array $manSuffixes = null;

    /** @var array<string, string>|null */
    private ?array $manVsWomanSuffixes = null;

    /** @var array<string, string>|null */
    private ?array $womanFirstVsLastNameSuffixes = null;

    /**
     * Vrací jméno vyskloňované do 5. pádu
     * @param string $name Jméno v původním tvaru
     * @param boolean|null $isWoman
     * @param boolean|null $isLastName
     * @return string Jméno v 5. pádu
     */
    public function vocative(string $name, ?bool $isWoman = null, ?bool $isLastName = null): string
    {
        $name = trim($name);
        if ($name === '' || preg_match('~([^[:alpha:]]|[^\p{Latin}])$~u', $name)) {
            return $name; // empty name or name with trailing non-letter or non-latin letter is left untouched
        }
        $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
        $key = mb_strtolower($name, 'UTF-8');

        $isOnlyLastName = $isLastName === true && isset(self::FIRST_NAMES[$key]);
        $isWoman ??= !($isOnlyLastName ? $this->hasMaleSuffix($key) : $this->isMale($key));

        if ($isWoman) {
            if ($isLastName === null) {
                [, $type] = $this->getMatchingSuffix(
                    $key,
                    $this->getWomanFirstVsLastNameSuffixes(),
                );

                $isLastName = $type === 'l' && (self::FIRST_NAMES[$key] ?? null) !== 'w';
            }

            if ($isLastName) {
                return $this->vocativeWomanLastName($name);
            }

            return $this->vocativeWomanFirstName($name);
        }

        return $this->vocativeMan($name, $key);
    }

    /**
     * Na základě jména nebo přijmení rozhodne o pohlaví
     * @param string $name Jméno v prvním pádu
     * @return boolean Rozhodne, jestli je jméno mužské
     */
    public function isMale(string $name): bool
    {
        $name = mb_strtolower(trim($name), 'UTF-8');
        $firstWord = explode(' ', $name)[0];
        $firstNameSex = self::FIRST_NAMES[$firstWord] ?? null;
        if ($firstNameSex === 'w' || ($firstNameSex === 'm' && $firstWord === $name)) {
            return $firstNameSex === 'm';
        }

        return $this->hasMaleSuffix($name);
    }

    private function hasMaleSuffix(string $name): bool
    {
        [, $sex] = $this->getMatchingSuffix(
            $name,
            $this->getManVsWomanSuffixes(),
        );

        return $sex !== 'w';
    }

    private function vocativeMan(string $name, string $key): string
    {
        [$match, $suffix] = $this->getMatchingSuffix(
            $key,
            $this->getManSuffixes(),
        );

        if ($match) {
            $name = mb_substr($name, 0, -1 * mb_strlen($match));
        }
        $name .= $suffix;

        return mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
    }

    private function vocativeWomanFirstName(string $name): string
    {
        if (mb_substr($name, -1) === 'a') {
            return mb_substr($name, 0, -1) . 'o';
        }

        return $name;
    }

    private function vocativeWomanLastName(string $name): string
    {
        return $name;
    }

    /**
     * @param array<string, string> $suffixes
     * @return array{string, string} matched suffix and its replacement
     */
    private function getMatchingSuffix(string $name, array $suffixes): array
    {
        // it is important(!) to try suffixes from longest to shortest
        foreach (range(mb_strlen($name), 1) as $length) {
            $suffix = mb_substr($name, -1 * $length);
            if (array_key_exists($suffix, $suffixes)) {
                return [$suffix, $suffixes[$suffix]];
            }
        }

        return ['', $suffixes['']];
    }

    /**
     * @return array<string, string>
     */
    private function getManSuffixes(): array
    {
        $this->manSuffixes ??= $this->readSuffixes('man_suffixes');

        return $this->manSuffixes;
    }

    /**
     * @return array<string, string>
     */
    private function readSuffixes(string $file): array
    {
        $filename = __DIR__ . '/data/' . $file;
        $serialized = file_get_contents($filename);
        if ($serialized === false) {
            throw new \RuntimeException("Can not read suffixes from {$filename}");
        }
        $suffixes = unserialize($serialized, ['allowed_classes' => false]);
        if (!is_array($suffixes)) {
            throw new \RuntimeException("Suffixes in {$filename} are not a serialized array");
        }

        /** @var array<string, string> $suffixes */
        return self::ADDED_SUFFIXES[$file] + $suffixes;
    }

    /**
     * @return array<string, string>
     */
    private function getManVsWomanSuffixes(): array
    {
        $this->manVsWomanSuffixes ??= $this->readSuffixes('man_vs_woman_suffixes');

        return $this->manVsWomanSuffixes;
    }

    /**
     * @return array<string, string>
     */
    private function getWomanFirstVsLastNameSuffixes(): array
    {
        $this->womanFirstVsLastNameSuffixes ??= $this->readSuffixes('woman_first_vs_last_name_suffixes');

        return $this->womanFirstVsLastNameSuffixes;
    }
}
