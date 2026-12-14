<?php

namespace App\Support;

use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\ViewErrorBag;

class SpaPageResponse
{
    public function render(
        string $page,
        array $props = [],
        string $title = 'Artisan Bakery',
        string $description = 'Handcrafted cakes made to order.',
        int $status = 200
    ): Response {
        $vite = app(Vite::class);
        $viteTags = $vite(['resources/css/app.css', 'resources/js/main.tsx'])->toHtml();
        $pageProps = json_encode(
            $props,
            JSON_THROW_ON_ERROR
                | JSON_HEX_TAG
                | JSON_HEX_APOS
                | JSON_HEX_AMP
                | JSON_HEX_QUOT
                | JSON_INVALID_UTF8_SUBSTITUTE
        );

        $html = sprintf(
            '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="%s"><meta name="description" content="%s"><title>%s</title>%s</head><body class="antialiased"><div id="app" data-page="%s"></div><script id="page-props" type="application/json">%s</script><noscript>This page needs JavaScript to display its interactive content.</noscript></body></html>',
            e(csrf_token()),
            e($description),
            e($title),
            $viteTags,
            e($page),
            $pageProps
        );

        return response($html, $status)
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function formProps(Request $request): array
    {
        $oldInput = $request->session()->get('_old_input', []);
        $oldInput = is_array($oldInput)
            ? array_filter(
                $oldInput,
                static fn (mixed $value, string|int $key): bool => ! in_array($key, [
                    '_token',
                    'password',
                    'password_confirmation',
                    'token',
                ], true) && (
                    is_string($value)
                    || is_int($value)
                    || is_float($value)
                    || is_bool($value)
                    || $value === null
                ),
                ARRAY_FILTER_USE_BOTH
            )
            : [];
        $errorBag = $request->session()->get('errors');

        return [
            'csrfToken' => csrf_token(),
            'oldInput' => (object) $oldInput,
            'errors' => $errorBag instanceof ViewErrorBag
                ? (object) $errorBag->getBag('default')->getMessages()
                : (object) [],
            'status' => $request->session()->get('status'),
        ];
    }

    public function pagination(LengthAwarePaginator $paginator): array
    {
        return [
            'currentPage' => $paginator->currentPage(),
            'lastPage' => $paginator->lastPage(),
            'perPage' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }
}
