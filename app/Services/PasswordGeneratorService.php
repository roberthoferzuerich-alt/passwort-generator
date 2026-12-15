<?php

namespace App\Services;

class PasswordGeneratorService
{
    private const LOWER_ALL = 'abcdefghijklmnopqrstuvwxyz';
    private const UPPER_ALL = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const NUMBERS_ALL = '0123456789';
    private const SYMBOLS_SAFE = '!@#$%&*?+-_=';

    // Gut lesbare Zeichensätze ohne verwechselbare Zeichen (0/O/o, 1/l/I)
    private const LOWER_CLEAR = 'abcdefghijkmnpqrstuvwxyz';
    private const UPPER_CLEAR = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    private const NUMBERS_CLEAR = '23456789';

    /**
     * Freundliche, gut merkbare deutsche Wörter für alltagstaugliche Passphrasen.
     */
    private const GERMAN_WORDS = [
        'Sonne', 'Berg', 'Blume', 'Stern', 'Wolke', 'Garten', 'Fluss', 'Wald',
        'Wiese', 'See', 'Vogel', 'Fuchs', 'Katze', 'Hund', 'Biber', 'Adler',
        'Apfel', 'Birne', 'Kirsche', 'Karotte', 'Honig', 'Kaffee', 'Kuchen', 'Brot',
        'Bruecke', 'Schloss', 'Turm', 'Haus', 'Boot', 'Zug', 'Fahrrad', 'Kompass',
        'Laterne', 'Kerze', 'Feder', 'Muschel', 'Kiesel', 'Kristall', 'Regen', 'Schnee',
        'Sommer', 'Herbst', 'Winter', 'Morgen', 'Abend', 'Traum', 'Reise', 'Hafen',
        'Insel', 'Gipfel', 'Tal', 'Quelle', 'Teich', 'Felsen', 'Buche', 'Tanne',
        'Linde', 'Rose', 'Tulpe', 'Lilie', 'Klee', 'Moos', 'Farn', 'Ahorn',
        'Falke', 'Eule', 'Schwan', 'Reh', 'Igel', 'Dachs', 'Hase', 'Otter',
        'Pinsel', 'Farbe', 'Leinwand', 'Buch', 'Brief', 'Karte', 'Glocke', 'Harfe',
        'Klang', 'Lied', 'Tanz', 'Freude', 'Ruhe', 'Licht', 'Funken', 'Glanz',
        'Anker', 'Segel', 'Welle', 'Strand', 'Duene', 'Leuchtturm', 'Korb', 'Kissen',
    ];

    /**
     * Erzeugt 1 bis 20 Passwörter anhand von Presets oder individuellen Optionen.
     *
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public function generate(array $options = []): array
    {
        $preset = isset($options['preset']) ? strtolower((string) $options['preset']) : null;

        // Sinnvolle Standardwerte je Preset
        $defaults = match ($preset) {
            'merkbar' => [
                'mode' => 'passphrase',
                'words' => 3,
                'length' => 18,
                'upper' => true,
                'lower' => true,
                'numbers' => true,
                'symbols' => true,
                'exclude_ambiguous' => true,
            ],
            'bank' => [
                'mode' => 'random',
                'words' => 4,
                'length' => 20,
                'upper' => true,
                'lower' => true,
                'numbers' => true,
                'symbols' => true,
                'exclude_ambiguous' => true,
            ],
            'standard' => [
                'mode' => 'random',
                'words' => 3,
                'length' => 16,
                'upper' => true,
                'lower' => true,
                'numbers' => true,
                'symbols' => false,
                'exclude_ambiguous' => true,
            ],
            default => [
                'mode' => 'random',
                'words' => 3,
                'length' => 16,
                'upper' => true,
                'lower' => true,
                'numbers' => true,
                'symbols' => true,
                'exclude_ambiguous' => true,
            ],
        };

        $mode = in_array($options['mode'] ?? $defaults['mode'], ['random', 'passphrase'], true)
            ? (string) ($options['mode'] ?? $defaults['mode'])
            : $defaults['mode'];

        $length = max(6, min(128, (int) ($options['length'] ?? $defaults['length'])));
        $words = max(2, min(6, (int) ($options['words'] ?? $defaults['words'])));
        $count = max(1, min(20, (int) ($options['count'] ?? 1)));

        $useUpper = $this->toBool($options['upper'] ?? null, $defaults['upper']);
        $useLower = $this->toBool($options['lower'] ?? null, $defaults['lower']);
        $useNumbers = $this->toBool($options['numbers'] ?? null, $defaults['numbers']);
        $useSymbols = $this->toBool($options['symbols'] ?? null, $defaults['symbols']);
        $excludeAmbiguous = $this->toBool($options['exclude_ambiguous'] ?? null, $defaults['exclude_ambiguous']);

        // Mindestens eine Zeichenklasse muss aktiv sein
        if (!$useUpper && !$useLower && !$useNumbers && !$useSymbols) {
            $useLower = true;
            $useNumbers = true;
        }

        $passwords = [];
        for ($i = 0; $i < $count; $i++) {
            if ($mode === 'passphrase') {
                $generated = $this->generatePassphrase($words, $useNumbers, $useSymbols);
                $entropy = $this->calculatePassphraseEntropy($words, $useNumbers, $useSymbols);
            } else {
                $generated = $this->generateRandomPassword(
                    $length,
                    $useUpper,
                    $useLower,
                    $useNumbers,
                    $useSymbols,
                    $excludeAmbiguous
                );
                $entropy = $this->calculateRandomEntropy(
                    $length,
                    $useUpper,
                    $useLower,
                    $useNumbers,
                    $useSymbols,
                    $excludeAmbiguous
                );
            }

            $strength = $this->evaluateStrength($entropy);
            $passwords[] = [
                'value' => $generated,
                'length' => strlen($generated),
                'strength' => $strength['code'],
                'strength_label' => $strength['label'],
                'entropy_bits' => round($entropy, 1),
            ];
        }

        return [
            'status' => 'ok',
            'mode' => $mode,
            'preset' => $preset,
            'count' => count($passwords),
            'passwords' => $passwords,
        ];
    }

    protected function generateRandomPassword(
        int $length,
        bool $useUpper,
        bool $useLower,
        bool $useNumbers,
        bool $useSymbols,
        bool $excludeAmbiguous
    ): string {
        $sets = [];
        if ($useLower) {
            $sets[] = $excludeAmbiguous ? self::LOWER_CLEAR : self::LOWER_ALL;
        }
        if ($useUpper) {
            $sets[] = $excludeAmbiguous ? self::UPPER_CLEAR : self::UPPER_ALL;
        }
        if ($useNumbers) {
            $sets[] = $excludeAmbiguous ? self::NUMBERS_CLEAR : self::NUMBERS_ALL;
        }
        if ($useSymbols) {
            $sets[] = self::SYMBOLS_SAFE;
        }

        $allChars = implode('', $sets);
        $chars = [];

        // Garantiert mindestens ein Zeichen aus jeder gewählten Gruppe
        foreach ($sets as $set) {
            if (count($chars) < $length) {
                $chars[] = $set[random_int(0, strlen($set) - 1)];
            }
        }

        $maxIndex = strlen($allChars) - 1;
        while (count($chars) < $length) {
            $chars[] = $allChars[random_int(0, $maxIndex)];
        }

        // Kryptografisch sicheres Mischen (Fisher-Yates mit random_int)
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }

    protected function generatePassphrase(int $wordCount, bool $useNumbers, bool $useSymbols): string
    {
        $pool = self::GERMAN_WORDS;
        $poolSize = count($pool);
        $chosen = [];

        while (count($chosen) < $wordCount) {
            $word = $pool[random_int(0, $poolSize - 1)];
            if (!in_array($word, $chosen, true)) {
                $chosen[] = $word;
            }
        }

        if ($useNumbers) {
            $num = (string) random_int(12, 98);
            // Füge die zweistellige Zahl sauber zwischen den Wörtern ein
            array_splice($chosen, min(2, count($chosen)), 0, [$num]);
        }

        $phrase = implode('-', $chosen);

        if ($useSymbols) {
            $endSymbols = ['!', '?', '#', '*', '+'];
            $phrase .= $endSymbols[random_int(0, count($endSymbols) - 1)];
        }

        return $phrase;
    }

    protected function calculateRandomEntropy(
        int $length,
        bool $useUpper,
        bool $useLower,
        bool $useNumbers,
        bool $useSymbols,
        bool $excludeAmbiguous
    ): float {
        $poolSize = 0;
        if ($useLower) {
            $poolSize += strlen($excludeAmbiguous ? self::LOWER_CLEAR : self::LOWER_ALL);
        }
        if ($useUpper) {
            $poolSize += strlen($excludeAmbiguous ? self::UPPER_CLEAR : self::UPPER_ALL);
        }
        if ($useNumbers) {
            $poolSize += strlen($excludeAmbiguous ? self::NUMBERS_CLEAR : self::NUMBERS_ALL);
        }
        if ($useSymbols) {
            $poolSize += strlen(self::SYMBOLS_SAFE);
        }

        if ($poolSize <= 1) {
            return 0.0;
        }

        return $length * log($poolSize, 2);
    }

    protected function calculatePassphraseEntropy(int $wordCount, bool $useNumbers, bool $useSymbols): float
    {
        $bits = $wordCount * log(count(self::GERMAN_WORDS), 2);
        if ($useNumbers) {
            $bits += log(87, 2);
        }
        if ($useSymbols) {
            $bits += log(5, 2);
        }
        return $bits;
    }

    /**
     * @return array{code: string, label: string}
     */
    protected function evaluateStrength(float $entropyBits): array
    {
        if ($entropyBits >= 72) {
            return ['code' => 'sehr_stark', 'label' => 'Sehr sicher 🛡️'];
        }
        if ($entropyBits >= 50) {
            return ['code' => 'stark', 'label' => 'Gut geschützt 👍'];
        }
        if ($entropyBits >= 35) {
            return ['code' => 'mittel', 'label' => 'Mittel (besser etwas länger)'];
        }
        return ['code' => 'schwach', 'label' => 'Zu kurz ⚠️'];
    }

    protected function toBool(mixed $value, bool $default): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }
        if (is_bool($value)) {
            return $value;
        }
        $str = strtolower(trim((string) $value));
        if (in_array($str, ['1', 'true', 'yes', 'on', 'ja'], true)) {
            return true;
        }
        if (in_array($str, ['0', 'false', 'no', 'off', 'nein'], true)) {
            return false;
        }
        return $default;
    }
}
