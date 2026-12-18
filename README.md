[![Tests](https://github.com/granam/latvian-vocative/actions/workflows/run-tests.yml/badge.svg)](https://github.com/granam/latvian-vocative/actions/workflows/run-tests.yml)
[![License](https://poser.pugx.org/granam/latvian-vocative/license)](https://packagist.org/packages/granam/latvian-vocative)

# Latvian vocative

The vocative (vokatīvs, uzrunas forma) of Latvian names, for a salutation in an email for example.

```bash
composer require granam/latvian-vocative
```

It needs PHP 8.2 or newer.

```php
<?php
use Granam\LatvianVocative\Gender;
use Granam\LatvianVocative\LatvianName;

$name = new LatvianName();
$name->vocative('Jānis'); // 'Jāni'
$name->vocative('Toms Ozols'); // 'Tom Ozol'
$name->vocative('Mikus'); // 'Miku'
$name->vocative('Anna Bērziņa'); // 'Anna Bērziņa', names of women do not change
$name->vocative('Dārgais klients'); // 'Dārgais klient'
$name->vocative('JĀNIS BĒRZIŅŠ'); // 'JĀNI BĒRZIŅ'
$name->gender('Māra Dejus'); // Gender::Feminine
```

- Names of men and their family names take the vocative: -is → -i, *Jāni*; -us → -u, *Miku*; other -s and -š are
dropped, *Tom*, *Mārtiņ*, *Bērziņ*. Names in -a, -e or -o stay, *Liepa*, *Oto*.
- After a vowel the ending is foreign and stays, *Thomas*, *Klaus*, *Tomás*, and so do some foreign names listed in
the library, *Chris*, *Boris*, *Hans*. An unlisted one loses its -s, *Ross* → *Ros*.
- Names of men in -a or -e which the library lists stay and are masculine, *Nikita*, *Iļja*, *Ilya*, *Joe*; an
unlisted one is taken for a name of a woman.
- Names of women stay as they are, and so does every word of a name of a woman, *Māra Dejus*. But a Latvian ending
of a man wins over -a or -e, so *Anna Williams* is taken for a man and becomes *Anna William*.
- *kungs*, *kundze*, *draugs* and the adjectives *cienījamais*, *godātais*, *dārgais* or *mīļais* stay, *Cienījamais
kungs*. *klients*, *kolēģis*, *lasītājs*, *partneris* and *biedrs* take the vocative, *Dārgais kolēģi*, as does a noun
in lower case after such an adjective in -ējs, -ājs, -nieks, -iņš or -is, *Dārgais skolotāj*. Write a noun with a
capital letter and it is taken for a name.
- A word right before *kungs* or *kundze* is a family name in the genitive and stays, *Godātais Bērziņa kungs*. So
do not put `[lastname|vocative] kungs` into an email: the family name has to be in the genitive there.
- The gender comes from such a word, else from the first name with a clear ending, -s, -š or -o for men, else from a
weak one, -a or -e for women, -us or -s and -š after a vowel for men, *Thomas*. *Liepa Jānis* is a man, but *Dejus Māra* is taken for one too and becomes *Deju Māra*.
- Greetings stay, *Sveiki*, *Labdien*, *Sveicināts*.
- Names in other scripts, *Иван*, are left as they are, with no gender.

## Where the rules come from
From [deklinators](https://github.com/latvianapps/deklinators) (MIT), the declension of Latvian words in JavaScript,
with the option for proper nouns. Its cases of the vocative are tests here too. The vocative of names in -us, *Miku*,
is that of [Tēzaurs](https://tezaurs.lv/Mikus), the dictionary of the University of Latvia.

Checked against the given names in [Wiktionary](https://en.wiktionary.org/wiki/Category:Latvian_given_names), taken
from [kaikki.org](https://kaikki.org/dictionary/Latvian/) on 18 December 2026:
- 267 of 268 names of men get the right gender; the last one, *Elīza*, is a name of women too
- all 297 names of women stay as they are and get the right gender
- only 23 names of men there have a vocative, and 20 agree; the rest are names in -us, where Wiktionary keeps the
nominative, *Mikus*, and Tēzaurs has *Miku*

Wiktionary is under CC BY-SA, so it is not part of the tests.

## Development
You need only Docker and `make`. `make ci` runs ECS, PHPStan and Rector on PHP 8.5 and the tests on PHP 8.2 to 8.5.
