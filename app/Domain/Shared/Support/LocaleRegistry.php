<?php

namespace App\Domain\Shared\Support;

final class LocaleRegistry
{
    public const SUPPORTED = ['ar', 'en', 'fr'];

    public const DEFAULT = 'ar';

    /**
     * Metadata for each officially supported language.
     *
     * @return array<string, array{code: string, dir: string, label: string, native: string, centerName: string, affiliation: string, fullTitle: string, logoPath: string}>
     */
    public static function all(): array
    {
        return [
            'ar' => [
                'code' => 'ar',
                'dir' => 'rtl',
                'label' => 'العربية',
                'native' => 'العربية',
                'centerName' => 'المركز العربي لتبادل الأخبار والبرامج',
                'affiliation' => 'تابع لاتحاد إذاعات الدول العربية (ASBU)',
                'fullTitle' => 'المركز العربي لتبادل الأخبار والبرامج — تابع لاتحاد إذاعات الدول العربية (ASBU)',
                'logoPath' => '/images/brand/asbu-logo-ar.png',
            ],
            'en' => [
                'code' => 'en',
                'dir' => 'ltr',
                'label' => 'English',
                'native' => 'EN',
                'centerName' => 'Arab News and Programs Exchange Center',
                'affiliation' => 'Affiliated with the Arab States Broadcasting Union (ASBU)',
                'fullTitle' => 'Arab News and Programs Exchange Center — Affiliated with ASBU',
                'logoPath' => '/images/brand/asbu-logo-en.png',
            ],
            'fr' => [
                'code' => 'fr',
                'dir' => 'ltr',
                'label' => 'Français',
                'native' => 'FR',
                'centerName' => 'Centre Arabe d’Échange d’Informations et de Programmes',
                'affiliation' => 'Affilié à l’Union de Radiodiffusion des États Arabes (ASBU)',
                'fullTitle' => 'Centre Arabe d’Échange d’Informations et de Programmes — Affilié à l’ASBU',
                'logoPath' => '/images/brand/asbu-emblem.png',
            ],
        ];
    }

    public static function isSupported(?string $locale): bool
    {
        return is_string($locale) && in_array($locale, self::SUPPORTED, true);
    }

    public static function normalize(?string $locale): string
    {
        return self::isSupported($locale) ? (string) $locale : self::DEFAULT;
    }

    /**
     * @return array{code: string, dir: string, label: string, native: string, centerName: string, affiliation: string, fullTitle: string, logoPath: string}
     */
    public static function meta(?string $locale): array
    {
        $normalized = self::normalize($locale);

        return self::all()[$normalized];
    }
}
