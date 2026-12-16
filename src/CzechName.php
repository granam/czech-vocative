<?php

declare(strict_types=1);

namespace Granam\CzechVocative;

class CzechName
{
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
        if ($name === '' || preg_match('~[^[:alpha:]]$~u', $name)) {
            return $name; // empty name or name with trailing non-letter is left untouched
        }
        $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
        $key = mb_strtolower($name, 'UTF-8');

        $isWoman ??= !$this->isMale($key);

        if ($isWoman) {
            if ($isLastName === null) {
                [, $type] = $this->getMatchingSuffix(
                    $key,
                    $this->getWomanFirstVsLastNameSuffixes(),
                );

                $isLastName = $type === 'l';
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

    /** @var array<string, string>|null */
    private ?array $_manSuffixes = null;
    /** @var array<string, string>|null */
    private ?array $_manVsWomanSuffixes = null;
    /** @var array<string, string>|null */
    private ?array $_womanFirstVsLastSuffixes = null;

    /**
     * @return array<string, string>
     */
    private function getManSuffixes(): array
    {
        $this->_manSuffixes ??= $this->readSuffixes('man_suffixes');

        return $this->_manSuffixes;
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
        return $suffixes;
    }

    /**
     * @return array<string, string>
     */
    private function getManVsWomanSuffixes(): array
    {
        $this->_manVsWomanSuffixes ??= $this->readSuffixes('man_vs_woman_suffixes');

        return $this->_manVsWomanSuffixes;
    }

    /**
     * @return array<string, string>
     */
    private function getWomanFirstVsLastNameSuffixes(): array
    {
        $this->_womanFirstVsLastSuffixes ??= $this->readSuffixes('woman_first_vs_last_name_suffixes');

        return $this->_womanFirstVsLastSuffixes;
    }
}
