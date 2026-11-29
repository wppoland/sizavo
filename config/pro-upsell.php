<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package sizavo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Sizavo Pro',
    'url'        => 'https://plogins.com/sizavo-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'The 0.4.0 release completes the Track 3 roadmap wedge list.',
        'pl' => 'Wydanie 0.4.0 dostarcza pełny zestaw funkcji roadmapy Track 3.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Store-wide default chart', 'desc' => 'Fallback chart for every product with no chart of its own.'],
            'pl' => ['title' => 'Domyślna tabela rozmiarów', 'desc' => 'Tabela zapasowa dla produktów bez własnego przypisania.'],
        ],
        [
            'en' => ['title' => 'Per-variation charts', 'desc' => 'Show a different chart depending on the variation the shopper selects.'],
            'pl' => ['title' => 'Tabele dla wariantów', 'desc' => 'Inna tabela zależnie od wariantu wybranego przez klienta.'],
        ],
        [
            'en' => ['title' => 'Unit switching', 'desc' => 'Toggle the chart between cm and inch with one control.'],
            'pl' => ['title' => 'Przełączanie jednostek', 'desc' => 'Zmiana tabeli między cm a calami jednym przełącznikiem.'],
        ],
        [
            'en' => ['title' => 'Find my size', 'desc' => 'Measurement form that suggests a size from the chart.'],
            'pl' => ['title' => 'Znajdź mój rozmiar', 'desc' => 'Formularz pomiarów sugerujący rozmiar na podstawie tabeli.'],
        ],
        [
            'en' => ['title' => 'Import / export', 'desc' => 'JSON backup for all charts or CSV for a single chart.'],
            'pl' => ['title' => 'Import / eksport', 'desc' => 'Kopia zapasowa wszystkich tabel w JSON lub CSV pojedynczej tabeli.'],
        ],
    ],
];
