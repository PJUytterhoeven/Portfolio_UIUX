<?php

if (! function_exists('ph')) {
    /**
     * Ontsnapt tekst en maakt [PLACEHOLDER]- en [AANVULLEN]-stukken zichtbaar als label.
     * Gebruik: {!! ph(__('site.intro.text')) !!}
     */
    function ph(?string $text): string
    {
        $safe = e($text ?? '');

        return preg_replace('/\[([^\]]+)\]/u', '<span class="ph">[$1]</span>', $safe);
    }
}
