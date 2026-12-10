{{-- Rots met routes: één route per project, in de kleur van het project. --}}
<svg class="topo" viewBox="0 0 600 760" preserveAspectRatio="xMidYMax meet" role="group" aria-labelledby="topo-titel" data-focus="{{ $focus ?? '' }}">
    <title id="topo-titel">{{ __('site.projects.title') }}</title>
    <defs>
        <pattern id="gaten" width="28" height="28" patternUnits="userSpaceOnUse">
            <circle cx="14" cy="14" r="2.2" class="topo-hole"/>
        </pattern>
        <clipPath id="rots-vorm"><polygon points="28,690 44,540 74,420 114,318 168,228 240,150 326,102 414,110 482,164 528,252 556,362 570,486 574,690"/></clipPath>
    </defs>
    <g class="rock">
        <polygon class="rock-face" points="28,690 44,540 74,420 114,318 168,228 240,150 326,102 414,110 482,164 528,252 556,362 570,486 574,690"/>
        <g clip-path="url(#rots-vorm)">
            <polygon class="rock-light" points="28,690 44,540 74,420 114,318 206,520 150,690"/>
            <polygon class="rock-shade" points="414,110 482,164 528,252 556,362 570,486 574,690 478,690 474,486 404,318"/>
            <rect width="600" height="760" fill="url(#gaten)"/>
            <path class="rock-ridge" d="M240 150 L262 252 L206 520 M414 110 L404 318 L474 486 L478 690 M114 318 L206 520 L150 690 M262 252 L404 318"/>
        </g>
        <g class="volume volume-wood"><polygon class="vol-light" points="178,600 262,548 236,640"/><polygon class="vol-dark" points="262,548 300,628 236,640"/><circle class="vol-bolt" cx="225.3" cy="596.0" r="3"/></g>
        <g class="volume volume-wood"><polygon class="vol-light" points="392,380 468,352 444,446"/><polygon class="vol-dark" points="468,352 506,430 444,446"/><circle class="vol-bolt" cx="434.7" cy="392.7" r="3"/></g>
        <g class="volume volume-dark"><polygon class="vol-light" points="270,236 338,200 330,284"/><polygon class="vol-dark" points="338,200 372,262 330,284"/><circle class="vol-bolt" cx="312.7" cy="240.0" r="3"/></g>
        <g class="volume volume-dark"><polygon class="vol-light" points="96,470 150,450 140,520"/><polygon class="vol-dark" points="150,450 172,500 140,520"/><circle class="vol-bolt" cx="128.7" cy="480.0" r="3"/></g>
        <g class="volume volume-wood"><polygon class="vol-light" points="472,600 540,572 548,650 488,662"/><polygon class="vol-dark" points="540,572 566,610 548,650"/><circle class="vol-bolt" cx="512.0" cy="621.0" r="3"/></g>
        <polygon class="rock-outline" points="28,690 44,540 74,420 114,318 168,228 240,150 326,102 414,110 482,164 528,252 556,362 570,486 574,690"/>
        <line class="ground" x1="8" y1="690" x2="592" y2="690"/>
    </g>
    @php $p = $projects[0]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 1 ? ' is-focus' : '' }}" data-n="1" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-1); --i: 0" aria-label="1. {{ $c['name'] }}">
        <path class="route-hit" d="M96 690 C118.0 561.6, 128.0 446.6, 150 352"/>
        <rect class="route-hit-tag" x="66" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(119.8 649.8) rotate(-40)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(98.5 560.7) rotate(17)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(144.2 480.6) rotate(-26)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(124.6 390.5) rotate(31)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M96 690 C118.0 561.6, 128.0 446.6, 150 352"/>
        <path class="route-line" d="M96 690 C118.0 561.6, 128.0 446.6, 150 352" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="109.3" cy="605.4" r="5.5"/>
            <circle class="bolt" cx="121.3" cy="520.3" r="5.5"/>
            <circle class="bolt" cx="133.9" cy="435.3" r="5.5"/>
            <circle class="anchor" cx="150" cy="352" r="10"/>
            <circle class="anchor-in" cx="150" cy="352" r="4"/>
        </g>
        <rect class="start-tag" x="77" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="96" y="730" text-anchor="middle">1</text>
        <text class="route-label" x="164" y="330" text-anchor="start">{{ $c['name'] }}</text>
    </a>
    @php $p = $projects[1]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 2 ? ' is-focus' : '' }}" data-n="2" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-2); --i: 1" aria-label="2. {{ $c['name'] }}">
        <path class="route-hit" d="M180 690 C156.0 517.5, 246.0 363.1, 222 236"/>
        <rect class="route-hit-tag" x="150" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(159.1 644.4) rotate(10)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(198.2 554.2) rotate(-33)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(180.9 458.5) rotate(24)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(233.0 375.7) rotate(-19)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(209.1 281.0) rotate(38)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M180 690 C156.0 517.5, 246.0 363.1, 222 236"/>
        <path class="route-line" d="M180 690 C156.0 517.5, 246.0 363.1, 222 236" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="176.9" cy="597.4" r="5.5"/>
            <circle class="bolt" cx="188.6" cy="506.4" r="5.5"/>
            <circle class="bolt" cx="207.4" cy="416.6" r="5.5"/>
            <circle class="bolt" cx="223.4" cy="326.9" r="5.5"/>
            <circle class="anchor" cx="222" cy="236" r="10"/>
            <circle class="anchor-in" cx="222" cy="236" r="4"/>
        </g>
        <rect class="start-tag" x="161" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="180" y="730" text-anchor="middle">2</text>
        <text class="route-label" x="222" y="214" text-anchor="middle">{{ $c['name'] }}</text>
    </a>
    @php $p = $projects[2]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 3 ? ' is-focus' : '' }}" data-n="3" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-3); --i: 2" aria-label="3. {{ $c['name'] }}">
        <path class="route-hit" d="M264 690 C284.0 483.3, 280.0 298.3, 300 146"/>
        <rect class="route-hit-tag" x="234" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(285.1 645.2) rotate(-40)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(257.4 552.9) rotate(17)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(296.1 463.7) rotate(-26)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(266.2 371.0) rotate(31)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(304.8 282.4) rotate(-12)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(278.0 188.6) rotate(15)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M264 690 C284.0 483.3, 280.0 298.3, 300 146"/>
        <path class="route-line" d="M264 690 C284.0 483.3, 280.0 298.3, 300 146" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="271.5" cy="598.5" r="5.5"/>
            <circle class="bolt" cx="276.9" cy="508.7" r="5.5"/>
            <circle class="bolt" cx="281.2" cy="416.8" r="5.5"/>
            <circle class="bolt" cx="285.3" cy="326.6" r="5.5"/>
            <circle class="bolt" cx="290.9" cy="236.3" r="5.5"/>
            <circle class="anchor" cx="300" cy="146" r="10"/>
            <circle class="anchor-in" cx="300" cy="146" r="4"/>
        </g>
        <rect class="start-tag" x="245" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="264" y="730" text-anchor="middle">3</text>
        <text class="route-label" x="300" y="124" text-anchor="middle">{{ $c['name'] }}</text>
    </a>
    @php $p = $projects[3]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 4 ? ' is-focus' : '' }}" data-n="4" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-4); --i: 3" aria-label="4. {{ $c['name'] }}">
        <path class="route-hit" d="M348 690 C326.0 478.0, 406.0 288.2, 384 132"/>
        <rect class="route-hit-tag" x="318" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(327.7 643.3) rotate(10)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(363.4 550.0) rotate(-33)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(339.5 453.4) rotate(24)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(386.9 366.2) rotate(-19)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(366.1 269.0) rotate(38)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(404.7 177.0) rotate(-35)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M348 690 C326.0 478.0, 406.0 288.2, 384 132"/>
        <path class="route-line" d="M348 690 C326.0 478.0, 406.0 288.2, 384 132" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="344.3" cy="596.1" r="5.5"/>
            <circle class="bolt" cx="350.5" cy="502.5" r="5.5"/>
            <circle class="bolt" cx="363.0" cy="409.8" r="5.5"/>
            <circle class="bolt" cx="377.1" cy="317.3" r="5.5"/>
            <circle class="bolt" cx="386.9" cy="224.6" r="5.5"/>
            <circle class="anchor" cx="384" cy="132" r="10"/>
            <circle class="anchor-in" cx="384" cy="132" r="4"/>
        </g>
        <rect class="start-tag" x="329" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="348" y="730" text-anchor="middle">4</text>
        <text class="route-label" x="384" y="110" text-anchor="middle">{{ $c['name'] }}</text>
    </a>
    @php $p = $projects[4]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 5 ? ' is-focus' : '' }}" data-n="5" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-5); --i: 4" aria-label="5. {{ $c['name'] }}">
        <path class="route-hit" d="M432 690 C456.0 502.3, 434.0 334.3, 458 196"/>
        <rect class="route-hit-tag" x="402" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(454.4 641.3) rotate(-40)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(426.2 540.6) rotate(17)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(461.9 442.1) rotate(-26)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(428.9 343.1) rotate(31)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(468.3 246.6) rotate(-12)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M432 690 C456.0 502.3, 434.0 334.3, 458 196"/>
        <path class="route-line" d="M432 690 C456.0 502.3, 434.0 334.3, 458 196" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="441.0" cy="590.6" r="5.5"/>
            <circle class="bolt" cx="444.4" cy="491.5" r="5.5"/>
            <circle class="bolt" cx="445.2" cy="392.5" r="5.5"/>
            <circle class="bolt" cx="447.7" cy="293.8" r="5.5"/>
            <circle class="anchor" cx="458" cy="196" r="10"/>
            <circle class="anchor-in" cx="458" cy="196" r="4"/>
        </g>
        <rect class="start-tag" x="413" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="432" y="730" text-anchor="middle">5</text>
        <text class="route-label" x="444" y="174" text-anchor="end">{{ $c['name'] }}</text>
    </a>
    @php $p = $projects[5]; $c = __('site.projects.items.' . $p['slug']); @endphp
    <a class="route{{ ($focus ?? '') == 6 ? ' is-focus' : '' }}" data-n="6" href="{{ route($locale . '.project', ['slug' => $p['slug']]) }}" style="--route: var(--color-route-6); --i: 5" aria-label="6. {{ $c['name'] }}">
        <path class="route-hit" d="M512 690 C492.0 556.2, 538.0 436.6, 518 338"/>
        <rect class="route-hit-tag" x="482" y="680" width="60" height="72" rx="8"/>
        <g class="jug" transform="translate(490.6 646.3) rotate(10)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(526.3 559.1) rotate(-33)"><path d="M-12 4 C-14 -6 -2 -12 9 -8 C16 -5 15 6 8 9 C2 11 -10 11 -12 4 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(501.5 467.6) rotate(24)"><path d="M-15 1 C-12 -8 12 -10 15 0 C16 6 9 6 0 4 C-9 7 -16 6 -15 1 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <g class="jug" transform="translate(539.9 380.8) rotate(-19)"><path d="M-14 3 C-15 -9 15 -9 14 3 C13 9 6 10 0 7 C-6 10 -13 9 -14 3 Z"/><circle r="2.6" cx="0" cy="0"/></g>
        <path class="route-halo" d="M512 690 C492.0 556.2, 538.0 436.6, 518 338"/>
        <path class="route-line" d="M512 690 C492.0 556.2, 538.0 436.6, 518 338" pathLength="1"/>
        <g class="route-gear">
            <circle class="bolt" cx="507.0" cy="601.0" r="5.5"/>
            <circle class="bolt" cx="513.6" cy="513.2" r="5.5"/>
            <circle class="bolt" cx="522.2" cy="425.6" r="5.5"/>
            <circle class="anchor" cx="518" cy="338" r="10"/>
            <circle class="anchor-in" cx="518" cy="338" r="4"/>
        </g>
        <rect class="start-tag" x="493" y="704" width="38" height="38" rx="6"/>
        <text class="start-num" x="512" y="730" text-anchor="middle">6</text>
        <text class="route-label" x="504" y="316" text-anchor="end">{{ $c['name'] }}</text>
    </a>
</svg>