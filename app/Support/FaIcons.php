<?php
namespace App\Support;

class FaIcons
{
    public static function list(): array
    {
        return [
            'fas fa-screwdriver-wrench' => 'Maintenance tools',
            'fas fa-bullhorn'           => 'Announcement',
            'fas fa-fire'               => 'Promotions',
            'fas fa-truck-fast'         => 'Fast delivery truck',

            'fas fa-bolt'               => 'Lightning fast',
            'fas fa-credit-card'        => 'Payment card',
            'fas fa-money-bill-wave'    => 'Money cash',
            'fas fa-hand-holding-dollar'=> 'Savings affordable',
            'fas fa-headset'            => 'Support headset',
            'fas fa-phone'              => 'Phone call',
            'fas fa-envelope'           => 'Email',
            'fab fa-whatsapp'           => 'WhatsApp',

            'fas fa-gears'              => 'Settings gears',
            'fas fa-triangle-exclamation' => 'Warning alert',
            'fas fa-circle-info'        => 'Information notice',

            'fas fa-bell'               => 'Bell notification',
            'fas fa-clock'              => 'Clock time delay',
            'fas fa-calendar-days'      => 'Calendar date',
            'fas fa-rotate'             => 'Refresh sync',
            'fas fa-circle-check'       => 'Success check',
            'fas fa-shield-halved'      => 'Security shield',
            'fas fa-lock'               => 'Lock secure',
            'fas fa-wifi'               => 'Wifi internet',
            'fas fa-signal'             => 'Network signal',
            'fas fa-mobile-screen'      => 'Mobile phone',
            'fas fa-gift'               => 'Gift promo',
            'fas fa-percent'            => 'Discount percent',
            'fas fa-tags'               => 'Price tags',
            'fas fa-star'               => 'Star rating',
            'fas fa-thumbs-up'          => 'Thumbs up',

            'fas fa-users'              => 'Customers people',
            'fas fa-heart'              => 'Heart love',
            'fas fa-rocket'             => 'Rocket launch',
            'fas fa-globe'              => 'Globe world',
        ];
    }

public static function html(string $class, string $label): string
{
    return '<span class="inline-flex items-center justify-center py-1"
        title="' . e($label) . '">'
        . '<i class="' . e($class) . ' fa-fw fa-xl"
        style="' . e(self::style($class)) . ' transition-colors duration-200"></i></span>';
}


    public static function options(): array
    {
        $out = [];
        foreach (self::list() as $class => $label) {
            $out[$class] = self::html($class, $label);
        }
        return $out;
    }

    public static function search(string $query): array
    {
        $out = [];
        foreach (self::list() as $class => $label) {
            if (str_contains(strtolower($label), strtolower($query))) {
                $out[$class] = self::html($class, $label);
            }
        }
        return $out;
    }

    public static function label(?string $class): ?string
    {
        $label = self::list()[$class] ?? null;
        return $label ? self::html($class, $label) : $class;
    }

    // Add your icon => colour rules here

public static function colors(): array
{
    return [
        // Delivery & logistics
        'fas fa-truck-fast'            => '#64748B',

        // Promotions & offers
        'fas fa-fire'                  => '#F97316',
        'fas fa-gift'                  => '#DB2777',
        'fas fa-percent'               => '#E11D48',
        'fas fa-tags'                  => '#D97706',

        // Speed & performance
        'fas fa-bolt'                  => '#EAB308',
        'fas fa-rocket'                => '#8B5CF6',

        // Payments & finance
        'fas fa-credit-card'           => '#2563EB',
        'fas fa-money-bill-wave'       => '#16A34A',
        'fas fa-hand-holding-dollar'   => '#059669',

        // Customer support & communication
        'fas fa-headset'               => '#0EA5E9',
        'fas fa-phone'                 => '#0891B2',
        'fas fa-envelope'              => '#6366F1',
        'fab fa-whatsapp'              => '#25D366',

        // System & maintenance
        'fas fa-screwdriver-wrench'    => '#DC2626',
        'fas fa-gears'                 => '#64748B',

        // Alerts & notifications
        'fas fa-triangle-exclamation'  => '#F59E0B',
        'fas fa-circle-info'           => '#0284C7',
        'fas fa-bullhorn'              => '#F97316',
        'fas fa-bell'                  => '#D97706',

        // Time & scheduling
        'fas fa-clock'                 => '#8B5CF6',
        'fas fa-calendar-days'         => '#6366F1',

        // Status & actions
        'fas fa-rotate'                => '#0D9488',
        'fas fa-circle-check'          => '#16A34A',

        // Security
        'fas fa-shield-halved'         => '#0D9488',
        'fas fa-lock'                  => '#475569',

        // Connectivity
        'fas fa-wifi'                  => '#2563EB',
        'fas fa-signal'                => '#0891B2',
        'fas fa-mobile-screen'         => '#6366F1',

        // Ratings & engagement
        'fas fa-star'                  => '#EAB308',
        'fas fa-thumbs-up'             => '#16A34A',
        'fas fa-users'                 => '#8B5CF6',
        'fas fa-heart'                 => '#E11D48',

        // General
        'fas fa-globe'                 => '#0EA5E9',
    ];
}

public static function style(?string $class): string
{
    $color = self::colors()[$class] ?? null;

    return $color ? 'color: ' . $color . ';' : '';
}


}
