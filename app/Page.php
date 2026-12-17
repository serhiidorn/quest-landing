<?php

declare(strict_types=1);

namespace Archive;

/** Renders the landing page in both languages and the small files for search engines. */
final readonly class Page
{
    private const array PATHS = ['uk' => '/', 'en' => '/en/'];

    public function __construct(private App $app, private string $siteUrl)
    {
    }

    public function show(string $language): void
    {
        $content = Content::load($this->app->root, $language);
        $this->render('page', [
            'language' => $language,
            't' => $content->texts,
            'names' => $content->quests,
            'catalog' => $this->app->catalog,
            'siteUrl' => $this->siteUrl,
            'paths' => self::PATHS,
            'assets' => $this->assets(),
            'data' => $this->scriptData($content),
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->render('not-found', ['t' => Content::load($this->app->root, 'uk')->texts, 'assets' => $this->assets()]);
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $this->render('sitemap', ['siteUrl' => $this->siteUrl, 'paths' => self::PATHS]);
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nDisallow: /api/\n\nSitemap: {$this->siteUrl}/sitemap.xml\n";
    }

    /** @param array<string, mixed> $variables */
    private function render(string $template, array $variables): void
    {
        (static function (string $file, array $variables): void {
            extract($variables, EXTR_SKIP);
            require $file;
        })("{$this->app->root}/templates/{$template}.php", $variables);
    }

    /**
     * File names with hashes from the Vite build.
     *
     * @return array{script: string, styles: list<string>, fonts: list<string>}
     */
    private function assets(): array
    {
        $file = "{$this->app->root}/public/build/manifest.json";
        if (!is_file($file)) {
            throw new \RuntimeException('Run bin/app build first.');
        }
        /** @var array<string, array{file: string, css?: list<string>}> $manifest */
        $manifest = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        $entry = $manifest['frontend/main.ts'];
        $url = static fn (string $name): string => "/build/{$name}";

        // The two faces of the first screen; the rest load when the text needs them.
        $fonts = array_filter(
            array_column($manifest, 'file'),
            static fn (string $name): bool => preg_match('~/(prata-cyrillic-400|geologica-cyrillic-wght)-normal-.*\.woff2$~', $name) === 1,
        );

        return [
            'script' => $url($entry['file']),
            'styles' => array_map($url, $entry['css'] ?? []),
            'fonts' => array_map($url, array_values($fonts)),
        ];
    }

    /** Everything the scripts need, as JSON inside the page. */
    private function scriptData(Content $content): string
    {
        $pricing = $this->app->pricing;

        return json_encode([
            'language' => $content->language,
            'texts' => $content->texts['js'],
            'pricing' => [
                'includedPlayers' => $pricing->includedPlayers,
                'extraPlayer' => $pricing->extraPlayer,
                'weekend' => $pricing->weekend,
                'codeDiscountPercent' => $pricing->codeDiscountPercent,
            ],
            'quests' => array_map(static fn (Quest $quest): array => [
                'id' => $quest->id,
                'name' => $content->quests[$quest->id]['name'],
                'difficulty' => $quest->difficulty,
                'minPlayers' => $quest->minPlayers,
                'maxPlayers' => $quest->maxPlayers,
                'age' => $quest->age,
                'price' => $quest->price,
            ], array_values($this->app->catalog->all())),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }
}
