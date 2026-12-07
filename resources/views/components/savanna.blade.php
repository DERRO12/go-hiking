@props(['soft' => false])
{{-- Savanna horizon: distant volcano ridges, acacia trees and bush line (Tefxia signature edge). Uses currentColor. --}}
<svg {{ $attributes->merge(['class' => 'savanna'.($soft ? ' savanna--soft' : '')]) }} viewBox="0 0 1440 150" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 108 L90 92 L170 100 L250 74 L300 82 L360 58 L390 52 L420 60 L470 80 L560 88 L640 70 L700 76 L760 96 L860 90 L940 66 L985 50 L1010 46 L1040 56 L1090 78 L1180 86 L1260 72 L1330 84 L1440 78 L1440 150 L0 150 Z" fill="currentColor" opacity=".35"/>
    <path d="M985 50 L1010 46 L1000 52 Z M360 58 L390 52 L380 58 Z" fill="#F5F2EA" opacity=".6"/>
    <path d="M0 122 Q120 108 240 118 T480 116 T720 120 T960 112 T1200 120 T1440 114 L1440 150 L0 150 Z" fill="currentColor" opacity=".6"/>
    <g fill="currentColor">
        {{-- acacias: flat umbrella crowns on thin trunks --}}
        <path d="M118 120 l2 -26 h2 l2 26 z M84 96 q37 -22 76 0 q-10 5 -38 4 q-28 1 -38 -4 z"/>
        <path d="M410 124 l1.5 -18 h2 l1.5 18 z M388 107 q25 -15 52 0 q-8 4 -26 3 q-18 1 -26 -3 z"/>
        <path d="M690 122 l2 -30 h2.5 l2 30 z M648 94 q47 -26 96 0 q-12 6 -48 5 q-36 1 -48 -5 z"/>
        <path d="M1110 124 l1.5 -20 h2 l1.5 20 z M1086 105 q27 -16 56 0 q-8 4 -28 3 q-20 1 -28 -3 z"/>
        <path d="M1330 121 l2 -24 h2 l2 24 z M1298 98 q35 -20 72 0 q-10 5 -36 4 q-26 1 -36 -4 z"/>
        {{-- bush line --}}
        <path d="M0 150 L0 128 Q10 120 20 128 Q28 118 40 127 Q52 119 62 128 Q80 121 96 130 Q118 122 138 131 Q160 120 180 130 Q210 123 236 132 Q262 124 290 131 Q320 122 350 132 Q380 124 410 132 Q440 122 470 131 Q500 125 530 132 Q560 121 592 131 Q620 124 650 132 Q690 122 726 131 Q760 124 792 132 Q820 123 850 131 Q884 122 916 131 Q950 124 982 132 Q1010 123 1040 131 Q1072 122 1104 132 Q1136 124 1166 131 Q1200 122 1232 131 Q1264 124 1296 132 Q1330 122 1362 131 Q1400 124 1440 130 L1440 150 Z"/>
    </g>
</svg>
