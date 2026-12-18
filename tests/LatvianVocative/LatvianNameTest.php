<?php

declare(strict_types=1);

namespace Granam\Tests\LatvianVocative;

use Granam\LatvianVocative\Gender;
use Granam\LatvianVocative\LatvianName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class LatvianNameTest extends TestCase
{
    #[Test]
    #[DataProvider('provideNames')]
    public function Name_gets_its_vocative(string $name, string $expectedVocative, ?Gender $expectedGender): void
    {
        $latvianName = new LatvianName();
        self::assertSame($expectedVocative, $latvianName->vocative($name));
        self::assertSame($expectedGender, $latvianName->gender($name));
    }

    /**
     * @return array<string|int, array{string, string, Gender|null}>
     */
    public static function provideNames(): array
    {
        return [
            'names of men in -is' => ['Jānis', 'Jāni', Gender::Masculine],
            ['Pēteris', 'Pēteri', Gender::Masculine],
            ['Kārlis', 'Kārli', Gender::Masculine],
            ['Andris', 'Andri', Gender::Masculine],
            ['Valdis', 'Valdi', Gender::Masculine],
            'names of men in -us' => ['Mikus', 'Miku', Gender::Masculine],
            ['Ingus', 'Ingu', Gender::Masculine],
            'names of men in -s and -š' => ['Toms', 'Tom', Gender::Masculine],
            ['Tomass', 'Tomas', Gender::Masculine],
            ['Aivars', 'Aivar', Gender::Masculine],
            ['Andrejs', 'Andrej', Gender::Masculine],
            ['Edgars', 'Edgar', Gender::Masculine],
            ['Raimonds', 'Raimond', Gender::Masculine],
            ['Mārtiņš', 'Mārtiņ', Gender::Masculine],
            ['Džons', 'Džon', Gender::Masculine],
            ['Aleksandrs', 'Aleksandr', Gender::Masculine],
            'names of men in -o' => ['Oto', 'Oto', Gender::Masculine],
            ['Bruno', 'Bruno', Gender::Masculine],
            'names of women stay' => ['Anna', 'Anna', Gender::Feminine],
            ['Ilze', 'Ilze', Gender::Feminine],
            ['Kristīne', 'Kristīne', Gender::Feminine],
            ['Aleksandra', 'Aleksandra', Gender::Feminine],
            ['Ieva', 'Ieva', Gender::Feminine],
            'names of men in -a and -e' => ['Nikita', 'Nikita', Gender::Masculine],
            ['Ņikita', 'Ņikita', Gender::Masculine],
            ['Iļja', 'Iļja', Gender::Masculine],
            ['Janka', 'Janka', Gender::Masculine],
            ['Mike', 'Mike', Gender::Masculine],
            ['Saša', 'Saša', null],
            ['Ilya', 'Ilya', Gender::Masculine],
            ['Vanja', 'Vanja', Gender::Masculine],
            ['Joe', 'Joe', Gender::Masculine],
            ['Jose', 'Jose', Gender::Masculine],
            'names of women in -s' => ['Agnes', 'Agnes', Gender::Feminine],
            ['Doris', 'Doris', Gender::Feminine],
            'foreign names after a vowel stay' => ['Thomas', 'Thomas', Gender::Masculine],
            ['James', 'James', null],
            ['Klaus', 'Klaus', Gender::Masculine],
            ['Louis', 'Louis', Gender::Masculine],
            ['Tomás', 'Tomás', Gender::Masculine],
            ['Lukáš', 'Lukáš', Gender::Masculine],
            ['Rhys', 'Rhys', Gender::Masculine],
            ['Inès', 'Inès', Gender::Feminine],
            ['Andreas', 'Andreas', Gender::Masculine],
            'foreign names in -is stay' => ['Chris', 'Chris', Gender::Masculine],
            ['Boris', 'Boris', Gender::Masculine],
            ['Kris', 'Kris', null],
            ['Andrés', 'Andrés', Gender::Masculine],
            ['Jerome', 'Jerome', Gender::Masculine],
            ['Hans', 'Hans', Gender::Masculine],
            'family names of men' => ['Jānis Bērziņš', 'Jāni Bērziņ', Gender::Masculine],
            ['Toms Ozols', 'Tom Ozol', Gender::Masculine],
            ['Pēteris Jankovskis', 'Pēteri Jankovski', Gender::Masculine],
            ['Jānis Liepa', 'Jāni Liepa', Gender::Masculine],
            ['Liepa Jānis', 'Liepa Jāni', Gender::Masculine],
            ['Andris Sirds', 'Andri Sirds', Gender::Masculine],
            ['Anna Sirds', 'Anna Sirds', Gender::Feminine],
            'a family name first' => ['Dejus Māra', 'Deju Māra', Gender::Masculine],
            'family names of women stay' => ['Anna Bērziņa', 'Anna Bērziņa', Gender::Feminine],
            ['Māra Dejus', 'Māra Dejus', Gender::Feminine],
            'double names' => ['Jānis-Pēteris', 'Jāni-Pēteri', Gender::Masculine],
            ['Anna Marija', 'Anna Marija', Gender::Feminine],
            'capitals' => ['JĀNIS BĒRZIŅŠ', 'JĀNI BĒRZIŅ', Gender::Masculine],
            'lower case name' => ['jānis', 'jāni', Gender::Masculine],
            'names without diacritics' => ['Janis Berzins', 'Jani Berzin', Gender::Masculine],
            'decomposed letters' => ["Ja\u{0304}nis", 'Jāni', Gender::Masculine],
            ["G\u{0327}irts", 'Ģirt', Gender::Masculine],
            ["MA\u{0304}RTIN\u{0327}S\u{030C}", 'MĀRTIŅ', Gender::Masculine],
            'an unknown combining mark' => ["Ja\u{0303}nis", "Ja\u{0303}nis", null],
            'salutations' => ['Cienījamais kungs', 'Cienījamais kungs', Gender::Masculine],
            ['Cienījamā kundze', 'Cienījamā kundze', Gender::Feminine],
            ['Godātais Bērziņa kungs', 'Godātais Bērziņa kungs', Gender::Masculine],
            'a genitive before kungs' => ['Godātais Mikus kungs', 'Godātais Mikus kungs', Gender::Masculine],
            ['CIENĪJAMAIS KUNGS', 'CIENĪJAMAIS KUNGS', Gender::Masculine],
            ['Kungs', 'Kungs', Gender::Masculine],
            ['Godātās dāmas un kungi', 'Godātās dāmas un kungi', null],
            ['Paldies', 'Paldies', null],
            ['Sveicināts, Jānis', 'Sveicināts, Jāni', Gender::Masculine],
            ['Esi sveicināta', 'Esi sveicināta', Gender::Feminine],
            ['Dārgais tēvs', 'Dārgais tēv', Gender::Masculine],
            'a noun without diacritics' => ['Dargais skolotajs', 'Dargais skolotaj', Gender::Masculine],
            ['Cienījamie kolēģi', 'Cienījamie kolēģi', null],
            ['Dārgais lasītājs', 'Dārgais lasītāj', Gender::Masculine],
            ['Dārgā lasītāja', 'Dārgā lasītāja', Gender::Feminine],
            ['Cienījamais kolēģis', 'Cienījamais kolēģi', Gender::Masculine],
            ['Dārgais klients', 'Dārgais klient', Gender::Masculine],
            ['Dārgais Klients', 'Dārgais Klient', Gender::Masculine],
            ['Dārgais skolotājs', 'Dārgais skolotāj', Gender::Masculine],
            ['Dārgais dalībnieks', 'Dārgais dalībniek', Gender::Masculine],
            ['Cienījamais direktors', 'Cienījamais direktors', Gender::Masculine],
            ['Dārgais biedrs', 'Dārgais biedri', Gender::Masculine],
            ['Sveiks, Toms', 'Sveiks, Tom', Gender::Masculine],
            ['Sveika, Anna', 'Sveika, Anna', Gender::Feminine],
            ['Mīļais draugs', 'Mīļais draugs', Gender::Masculine],
            ['Labdien, Jānis', 'Labdien, Jāni', Gender::Masculine],
            ['Sveiki', 'Sveiki', null],
            'other scripts stay' => ['Иван', 'Иван', null],
            ['Jānis Иванов', 'Jāni Иванов', Gender::Masculine],
            'no name' => ['', '', null],
            ['12345', '12345', null],
            ['-', '-', null],
        ];
    }

    /**
     * Proper nouns of deklinators, https://github.com/latvianapps/deklinators, MIT License
     *
     * @return array<array{string, string}>
     */
    public static function provideDeklinatorsVocatives(): array
    {
        return [
            ['Toms', 'Tom'],
            ['Jankovskis', 'Jankovski'],
        ];
    }

    #[Test]
    #[DataProvider('provideDeklinatorsVocatives')]
    public function Name_gets_the_vocative_of_deklinators(string $name, string $expectedVocative): void
    {
        self::assertSame($expectedVocative, (new LatvianName())->vocative($name));
    }

    #[Test]
    public function Text_which_is_not_utf_8_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new LatvianName())->vocative("\xC4");
    }

    #[Test]
    public function Text_which_is_not_utf_8_has_no_gender(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new LatvianName())->gender("\xC4");
    }
}
