<?php

namespace App\Controllers;

class Iphone extends BaseController
{
    /**
     * Display the iPhone 18 Pro futuristic landing page.
     *
     * @return string
     */
    public function index(): string
    {
        $data = [
            'meta' => [
                'title'       => 'iPhone 18 Pro and iPhone 18 Pro Max | FutureApple',
                'description' => 'A20 Pro chip. 48MP Pro Fusion camera system with variable aperture. Super Retina XDR display. Built for Apple Intelligence.',
                'author'      => 'Moreno',
                'canonical'   => 'https://moreno-futureapple.tech/iPhone-18-pro/',
                'year'        => date('Y') > 2026 ? date('Y') : 2026,
            ],
            'product' => [
                'name'          => 'iPhone 18 Pro',
                'series'        => 'Pro & Pro Max',
                'tagline'       => 'Pro. Beyond.',
                'subheadline'   => 'A20 Pro chip. 48MP Pro Fusion camera with variable aperture. Super Retina XDR display.',
                'priceStarting' => '$1,199',
                'currency'      => 'USD',
                'releaseWindow' => 'September 2026',
            ],
            'finishes' => [
                [
                    'id'          => 'burgundy',
                    'name'        => 'Burgundy',
                    'hex'         => '#4a1525',
                    'accentGlow'  => 'rgba(190, 24, 93, 0.45)',
                    'image'       => 'burgundy.png',
                    'description' => 'All-new deep burgundy finish engineered for a bold, refined Pro look.',
                ],
                [
                    'id'          => 'glacier',
                    'name'        => 'Glacier',
                    'hex'         => '#9ab4c8',
                    'accentGlow'  => 'rgba(125, 211, 252, 0.45)',
                    'image'       => 'glacier.png',
                    'description' => 'Cool, luminous glacier finish with a subtle metallic sheen.',
                ],
                [
                    'id'          => 'silver',
                    'name'        => 'Silver',
                    'hex'         => '#d9dde8',
                    'accentGlow'  => 'rgba(224, 231, 255, 0.6)',
                    'image'       => 'white.png',
                    'description' => 'Classic precision-crafted silver with a clean, timeless luster.',
                ],
                [
                    'id'          => 'black',
                    'name'        => 'Black',
                    'hex'         => '#111317',
                    'accentGlow'  => 'rgba(100, 116, 139, 0.45)',
                    'image'       => 'black.png',
                    'description' => 'Deep, understated black finish built for durability and elegance.',
                ],
            ],
            'bentoFeatures' => [
                [
                    'tag'         => 'PERFORMANCE',
                    'title'       => 'A20 Pro Chip',
                    'headline'    => '6-core CPU. 7-core GPU. Dual 16-core Neural Engine.',
                    'desc'        => 'Engineered with hardware-accelerated ray tracing, Neural Accelerators, and a next-generation vapor chamber for sustained Pro performance and iOS 27 Apple Intelligence.',
                    'colSpan'     => 'lg:col-span-8',
                    'gradient'    => 'from-blue-600/20 via-purple-600/10 to-transparent',
                    'badge'       => 'A20 Pro Silicon',
                    'stat'        => 'Dual 16-Core',
                    'statLabel'   => 'Neural Engine',
                ],
                [
                    'tag'         => 'DISPLAY',
                    'title'       => 'Super Retina XDR',
                    'headline'    => '6.3" & 6.9" OLED with ProMotion up to 120Hz.',
                    'desc'        => 'Up to 3,000 nits peak outdoor brightness, 1 nit minimum, Always-On display, True Tone, and a smaller Dynamic Island footprint.',
                    'colSpan'     => 'lg:col-span-4',
                    'gradient'    => 'from-cyan-500/20 via-blue-600/10 to-transparent',
                    'badge'       => '120Hz ProMotion',
                    'stat'        => '3,000 nits',
                    'statLabel'   => 'Peak Outdoor Brightness',
                ],
                [
                    'tag'         => 'BATTERY & CHARGING',
                    'title'       => 'All-Day Pro Battery',
                    'headline'    => 'A substantial leap in battery life.',
                    'desc'        => 'Powered by A20 Pro efficiency and a larger physical build, with fast charging, USB-C, MagSafe, and Qi2 wireless charging.',
                    'colSpan'     => 'lg:col-span-4',
                    'gradient'    => 'from-emerald-500/20 via-teal-600/10 to-transparent',
                    'badge'       => 'USB-C & MagSafe',
                    'stat'        => 'Qi2 Ready',
                    'statLabel'   => 'Fast Wireless Charging',
                ],
                [
                    'tag'         => 'CAMERA',
                    'title'       => '48MP Pro Fusion System',
                    'headline'    => 'Variable aperture Main, Ultra Wide & Telephoto.',
                    'desc'        => '48MP Fusion Main with variable aperture (ƒ/1.48 to ƒ/4.0), second-gen sensor-shift OIS, 4K 120 fps Dolby Vision, and Center Stage front camera.',
                    'colSpan'     => 'lg:col-span-8',
                    'gradient'    => 'from-purple-600/20 via-pink-600/10 to-transparent',
                    'badge'       => '48MP Triple Fusion',
                    'stat'        => 'ƒ/1.48–ƒ/4.0',
                    'statLabel'   => 'Variable Aperture Main',
                ],
            ],
            'specsComparison' => [
                [
                    'feature'   => 'Display Size & Tech',
                    'standard'  => '6.3" Super Retina XDR OLED (120Hz)',
                    'pro'       => '6.3" Super Retina XDR OLED (2622×1206, 460 ppi, 120Hz)',
                    'promax'    => '6.9" Super Retina XDR OLED (2868×1320, 460 ppi, 120Hz)',
                ],
                [
                    'feature'   => 'Chip & Neural Engine',
                    'standard'  => 'A20 chip',
                    'pro'       => 'A20 Pro (6-core CPU, 7-core GPU, Dual 16-core Neural Engine)',
                    'promax'    => 'A20 Pro (6-core CPU, 7-core GPU, Dual 16-core Neural Engine)',
                ],
                [
                    'feature'   => 'Camera System',
                    'standard'  => 'Dual 48MP Fusion Camera System',
                    'pro'       => '48MP Pro Fusion (Variable Aperture Main, Ultra Wide, Telephoto)',
                    'promax'    => '48MP Pro Fusion (Variable Aperture Main, Ultra Wide, Telephoto)',
                ],
                [
                    'feature'   => 'Thermal & Design',
                    'standard'  => 'Aerospace Aluminum',
                    'pro'       => 'Next-Gen Vapor Chamber + Pro Finishes',
                    'promax'    => 'Next-Gen Vapor Chamber + Pro Finishes',
                ],
                [
                    'feature'   => 'Battery & Charging',
                    'standard'  => 'USB-C, MagSafe & Qi2 Wireless',
                    'pro'       => 'Extended Pro Battery, USB-C, MagSafe & Qi2',
                    'promax'    => 'Longest iPhone Battery Life, USB-C, MagSafe & Qi2',
                ],
                [
                    'feature'   => 'Software & AI',
                    'standard'  => 'iOS 27 with Apple Intelligence',
                    'pro'       => 'iOS 27 with Apple Intelligence & Conversational Siri',
                    'promax'    => 'iOS 27 with Apple Intelligence & Conversational Siri',
                ],
                [
                    'feature'   => 'Storage Capacities',
                    'standard'  => '128GB / 256GB / 512GB',
                    'pro'       => '256GB / 512GB / 1TB / 2TB',
                    'promax'    => '256GB / 512GB / 1TB / 2TB',
                ],
            ],
            'pricingTiers' => [
                [
                    'model'       => 'iPhone 18 Pro',
                    'screen'      => '6.3-inch Super Retina XDR',
                    'price'       => '$1,199',
                    'monthly'     => '$49.95/mo',
                    'features'    => ['A20 Pro Chip', '48MP Pro Fusion Camera', 'Variable Aperture Main', '256GB – 2TB Storage'],
                    'highlighted' => true,
                ],
                [
                    'model'       => 'iPhone 18 Pro Max',
                    'screen'      => '6.9-inch Super Retina XDR',
                    'price'       => '$1,299',
                    'monthly'     => '$54.12/mo',
                    'features'    => ['A20 Pro Chip', '48MP Pro Fusion Camera', 'Longest iPhone Battery', '256GB – 2TB Storage'],
                    'highlighted' => false,
                ],
            ],
        ];
        return view('iphone_18_pro', $data);
    }
}
