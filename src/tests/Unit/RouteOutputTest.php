<?php

test('route files do not emit output before session cookies are sent', function () {
    foreach (glob(__DIR__ . '/../../routes/*.php') as $path) {
        $inlineOutput = array_filter(
            token_get_all(file_get_contents($path)),
            fn ($token) => is_array($token) && $token[0] === T_INLINE_HTML,
        );

        expect($inlineOutput)->toBeEmpty(basename($path) . ' must not emit inline output');
    }
});
