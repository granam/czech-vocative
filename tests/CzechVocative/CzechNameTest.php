<?php

declare(strict_types=1);

namespace Granam\Tests\CzechVocative;

use Granam\CzechVocative\CzechName;
use PHPUnit\Framework\TestCase;

class CzechNameTest extends TestCase
{
    private CzechName $czechName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->czechName = new CzechName();
    }

    public function testBasics(): void
    {
        self::assertTrue($this->czechName->isMale('Tom'));
        self::assertEquals('Tome', $this->czechName->vocative('Tom'));
        self::assertEquals('Tome', $this->czechName->vocative('toM'));
        self::assertEquals('Tome', $this->czechName->vocative('ToM'));
    }

    public function testManFirstNames(): void
    {
        foreach ($this->loadTests('man_first_name_tests') as [$name, $vocative]) {
            self::assertEquals($vocative, $this->czechName->vocative($name, false, false));
            self::assertEquals($vocative, $this->czechName->vocative($name, null, false));
            self::assertEquals($vocative, $this->czechName->vocative($name, false));
            self::assertEquals($vocative, $this->czechName->vocative($name));
            self::assertTrue($this->czechName->isMale($name));
        }
    }

    /**
     * @return list<array{string, string}> names and their expected vocatives
     */
    private function loadTests(string $name): array
    {
        $filename = __DIR__ . '/data/' . $name . '.txt';
        $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        self::assertNotFalse($lines, "Can not read {$filename}");

        $tests = [];
        foreach ($lines as $line) {
            $pair = explode(' ', rtrim($line), 2);
            self::assertCount(2, $pair, "Expected a name and its vocative in {$filename}: {$line}");
            $tests[] = [$pair[0], $pair[1]];
        }

        return $tests;
    }

    public function testManLastNames(): void
    {
        foreach ($this->loadTests('man_last_name_tests') as [$name, $vocative]) {
            self::assertEquals($vocative, $this->czechName->vocative($name, false, true));
            self::assertEquals($vocative, $this->czechName->vocative($name, null, true));
            self::assertEquals($vocative, $this->czechName->vocative($name, false));
            self::assertEquals($vocative, $this->czechName->vocative($name));
            self::assertTrue($this->czechName->isMale($name));
        }
    }

    public function testWomanFirstNames(): void
    {
        foreach ($this->loadTests('woman_first_name_tests') as [$name, $vocative]) {
            self::assertEquals($vocative, $this->czechName->vocative($name, true, false));
            self::assertEquals($vocative, $this->czechName->vocative($name, null, false));
            self::assertEquals($vocative, $this->czechName->vocative($name, true));
            self::assertEquals($vocative, $this->czechName->vocative($name));
            self::assertFalse($this->czechName->isMale($name));
        }
    }

    public function testWomanLastNames(): void
    {
        foreach ($this->loadTests('woman_last_name_tests') as [$name, $vocative]) {
            self::assertEquals($vocative, $this->czechName->vocative($name, true, true));
            self::assertEquals($vocative, $this->czechName->vocative($name, null, true));
            self::assertEquals($vocative, $this->czechName->vocative($name, true));
            self::assertEquals($vocative, $this->czechName->vocative($name));
            self::assertFalse($this->czechName->isMale($name));
        }
    }

    /**
     * @test
     */
    public function I_got_vocalized_non_human_names(): void
    {
        self::assertSame('Androide', $this->czechName->vocative('android'));
        self::assertSame('Blackberry', $this->czechName->vocative('blackberry'));
        self::assertSame('Apple', $this->czechName->vocative('apple'));
    }

    /**
     * @test
     */
    public function I_got_vocalized_familiar_non_human_names(): void
    {
        self::assertSame('Androiďáku', $this->czechName->vocative('androiďák'));
        self::assertSame('Androiďačko', $this->czechName->vocative('androiďačka'));
        self::assertSame('Fitnessáku', $this->czechName->vocative('fitnessák'));
        self::assertSame('Fitnessačko', $this->czechName->vocative('fitnessačka'));
    }

    /**
     * @test
     */
    public function I_got_untouched_name_with_trailing_non_letter(): void
    {
        self::assertSame('nokia?!', $this->czechName->vocative('nokia?!'));
    }

    /**
     * @test
     */
    public function I_got_vocalized_name_wrapped_by_white_spaces(): void
    {
        self::assertSame('Siemensi', $this->czechName->vocative("\n\t  siemens \n\t   "));
    }

    /**
     * @test
     */
    public function I_got_empty_string_for_empty_name(): void
    {
        self::assertSame('', $this->czechName->vocative(''));
        self::assertSame('', $this->czechName->vocative(" \n\t "));
        self::assertSame('', $this->czechName->vocative('', true));
        self::assertSame('', $this->czechName->vocative('', false, true));
    }

    /**
     * @test
     */
    public function I_got_untouched_name_with_trailing_dot(): void
    {
        self::assertSame('Petr.', $this->czechName->vocative('Petr.'));
    }

    /**
     * @test
     */
    public function I_got_vocalized_name_in_title_case_whatever_case_it_came_in(): void
    {
        self::assertSame('Petře', $this->czechName->vocative('PETR'));
        self::assertSame('Petře', $this->czechName->vocative('pETR'));
        self::assertSame('Ondřeji', $this->czechName->vocative('ONDŘEJ'));
    }

    /**
     * @test
     */
    public function I_can_force_gender(): void
    {
        self::assertSame('Michale', $this->czechName->vocative('Michal', false));
        self::assertSame('Michal', $this->czechName->vocative('Michal', true));
    }

    /**
     * @test
     */
    public function I_can_force_woman_name_to_be_first_or_last_name(): void
    {
        self::assertSame('Ivanova', $this->czechName->vocative('Ivanova'));
        self::assertSame('Ivanova', $this->czechName->vocative('Ivanova', true, true));
        self::assertSame('Ivanovo', $this->czechName->vocative('Ivanova', true, false));
    }

    /**
     * @test
     */
    public function I_got_only_last_word_of_full_name_vocalized(): void
    {
        self::assertSame('Jan Nováku', $this->czechName->vocative('Jan Novák'));
    }

    /**
     * @test
     */
    public function I_got_untouched_double_barrelled_woman_last_name(): void
    {
        self::assertSame('Nováková-Dvořáková', $this->czechName->vocative('Nováková-Dvořáková'));
    }

    /**
     * @test
     */
    public function White_space_around_a_name_does_not_matter(): void
    {
        foreach (['Nováková', 'Tereza', 'Ljubov', 'Yeva', 'Novák', 'Vova', 'Jan Novák', ''] as $name) {
            foreach ([" $name", "$name ", "\t$name\r\n"] as $nameWithSpaces) {
                self::assertSame($this->czechName->isMale($name), $this->czechName->isMale($nameWithSpaces), $name);
                self::assertSame($this->czechName->vocative($name), $this->czechName->vocative($nameWithSpaces));
            }
        }
        self::assertFalse($this->czechName->isMale('Nováková '));
    }

    /**
     * @test
     */
    public function I_got_untouched_woman_first_name_ending_with_a_consonant(): void
    {
        foreach (['Ljubov', 'Liubov', 'Lyubov', 'Ninel', 'Asel'] as $name) {
            self::assertFalse($this->czechName->isMale($name), $name);
            self::assertSame($name, $this->czechName->vocative($name));
            self::assertSame($name, $this->czechName->vocative(mb_strtoupper($name)));
        }
        self::assertSame('Ljubov Melnyk', $this->czechName->vocative('Ljubov Melnyk'));
        self::assertSame('Melnyk Ljubov', $this->czechName->vocative('Melnyk Ljubov'));
        self::assertSame('Ninel Kravčuk', $this->czechName->vocative('Ninel Kravčuk'));
    }

    /**
     * @test
     */
    public function Names_similar_to_woman_first_names_stay_masculine(): void
    {
        self::assertSame('Petrove', $this->czechName->vocative('Petrov'));
        self::assertSame('Karle', $this->czechName->vocative('Karel'));
        self::assertSame('Kasle', $this->czechName->vocative('Kasel'));
        self::assertTrue($this->czechName->isMale('Kasel'));
        foreach (['Kyj' => 'Kyji', 'Kij' => 'Kiji', 'Serhyj' => 'Serhyji', 'Nycka' => 'Nycko', 'Bogoljubov' => 'Bogoljubove', 'Nikolaj Bogolyubov' => 'Nikolaj Bogolyubove'] as $name => $vocative) {
            self::assertTrue($this->czechName->isMale($name), $name);
            self::assertSame($vocative, $this->czechName->vocative($name));
        }
    }

    /**
     * @test
     */
    public function First_name_used_as_last_name_does_not_change_the_gender(): void
    {
        self::assertTrue($this->czechName->isMale('Jan Asel'));
        self::assertSame('Jan Asle', $this->czechName->vocative('Jan Asel'));
        self::assertSame('Karel Ninele', $this->czechName->vocative('Karel Ninel'));
        self::assertFalse($this->czechName->isMale('Jana Vova'));
        self::assertSame('Jana Vova', $this->czechName->vocative('Jana Vova'));
        self::assertFalse($this->czechName->isMale('Vova Nováková'));
        self::assertSame('Vova Nováková', $this->czechName->vocative('Vova Nováková'));
        self::assertSame('Vova Petrenko', $this->czechName->vocative('Vova Petrenko'));
        self::assertSame('Petr Yeva', $this->czechName->vocative('Petr Yeva'));
        self::assertSame('Vova', $this->czechName->vocative('Vova', true));
        self::assertSame('Vova', $this->czechName->vocative('Vova', null, true));
        self::assertSame('Asle', $this->czechName->vocative('Asel', null, true));
        self::assertSame('Ninel Kravčuk', $this->czechName->vocative('Ninel Kravčuk', null, true));
    }

    /**
     * Names already right in 2.2.1 are here too, to keep them so.
     * @test
     * @testWith ["Nataša Natašo, Světlana Světlano, Oksana Oksano, Olena Oleno, Iryna Iryno, Tetiana Tetiano"]
     *           ["Natalija Natalijo, Nataliia Nataliio, Natalia Natalio, Yuliia Yuliio, Julija Julijo, Olha Olho"]
     *           ["Ljudmyla Ljudmylo, Kateryna Kateryno, Anastasiia Anastasiio, Viktoriia Viktoriio, Yeva Yevo"]
     *           ["Anastaja Anastajo, Nastaja Nastajo"]
     */
    public function I_got_vocalized_ukrainian_woman_first_names(string $namesWithVocatives): void
    {
        foreach ($this->splitPairs($namesWithVocatives) as [$name, $vocative]) {
            self::assertFalse($this->czechName->isMale($name), $name);
            self::assertSame($vocative, $this->czechName->vocative($name));
        }
    }

    /**
     * @test
     * @testWith ["Oleksandr Oleksandře, Serhij Serhiji, Andrij Andriji, Andrii Andrii, Volodymyr Volodymyre"]
     *           ["Mykola Mykolo, Dmytro Dmytro, Ihor Ihore, Oleh Olehu, Petro Petro, Vasyl Vasyle, Vova Vovo"]
     *           ["Ševčenko Ševčenko, Kravčuk Kravčuku, Melnyk Melnyku, Bondar Bondare"]
     */
    public function I_got_vocalized_ukrainian_man_names(string $namesWithVocatives): void
    {
        foreach ($this->splitPairs($namesWithVocatives) as [$name, $vocative]) {
            self::assertTrue($this->czechName->isMale($name), $name);
            self::assertSame($vocative, $this->czechName->vocative($name));
        }
    }

    /**
     * @test
     */
    public function I_got_untouched_last_names_declined_as_adjectives(): void
    {
        foreach (['Zelenskyj', 'Zelenskij', 'Zelenskiy', 'Zelenskyi', 'Chmelnyckyj', 'Vysockij', 'Bilyj', 'Sadovyj', 'Čornyj', 'Tolstyj'] as $name) {
            self::assertTrue($this->czechName->isMale($name), $name);
            self::assertSame($name, $this->czechName->vocative($name));
        }
        foreach (['Zelenska', 'Zelenskaja', 'Vysockaja', 'Bilaja', 'Sadovaja', 'Tolstaja', 'Chmelnycka', 'Vysocka'] as $name) {
            self::assertFalse($this->czechName->isMale($name), $name);
            self::assertSame($name, $this->czechName->vocative($name));
        }
    }

    /**
     * @test
     */
    public function I_got_vocalized_czech_names_written_without_diacritics(): void
    {
        self::assertSame('Ruzicko', $this->czechName->vocative('Ruzicka'));
        self::assertSame('Hrdlicko', $this->czechName->vocative('Hrdlicka'));
        self::assertSame('Kocko', $this->czechName->vocative('Kocka'));
    }

    /**
     * @test
     */
    public function I_got_untouched_name_in_other_than_latin_script(): void
    {
        foreach (['Оксана', 'Олександр', 'Микола', 'НАТАЛІЯ', 'Jan Шевченко', '王'] as $name) {
            foreach ([null, true, false] as $isWoman) {
                self::assertSame($name, $this->czechName->vocative($name, $isWoman));
            }
        }
    }

    /**
     * @return list<array{string, string}> names and their expected vocatives
     */
    private function splitPairs(string $namesWithVocatives): array
    {
        $pairs = [];
        foreach (explode(', ', $namesWithVocatives) as $nameWithVocative) {
            $pair = explode(' ', $nameWithVocative);
            self::assertCount(2, $pair, $nameWithVocative);
            $pairs[] = [$pair[0], $pair[1]];
        }

        return $pairs;
    }
}
