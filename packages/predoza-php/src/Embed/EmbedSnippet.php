<?php

declare(strict_types=1);

namespace Predoza\Embed;

/**
 * The HTML for a Predoza game or hub on your page: its element and embed.js, which must load once per page. One
 * instance per page render; render() and renderHub() print the script with the first element only.
 */
class EmbedSnippet
{
    public const SCRIPT_URL = 'https://play.predoza.com/embed/v1.js';

    private bool $scriptPrinted = false;

    public function __construct(
        private ?string $handoffUrl = '/predoza/handoff',
        private ?string $loginUrl = null,
        private ?string $registerUrl = null,
        private string $scriptUrl = self::SCRIPT_URL,
    ) {
    }

    /**
     * @param string|null $lang your page's language when your site has its own language switcher, e.g. "pl"
     * @param string|null $theme "light", "dark" or "auto"
     * @param string|null $class classes for the game's element on your page
     */
    public function render(string $game, ?string $lang = null, ?string $title = null, ?string $theme = null, ?string $class = null): string
    {
        return $this->withScript($this->element($game, $lang, $title, $theme, $class));
    }

    /**
     * @param string|null $lang your page's language when your site has its own language switcher, e.g. "pl"
     * @param string|null $theme "light", "dark" or "auto"
     * @param string|null $class classes for the hub's element on your page
     */
    public function renderHub(string $hub, ?string $lang = null, ?string $title = null, ?string $theme = null, ?string $class = null): string
    {
        return $this->withScript($this->hubElement($hub, $lang, $title, $theme, $class));
    }

    public function element(string $game, ?string $lang = null, ?string $title = null, ?string $theme = null, ?string $class = null): string
    {
        return self::div('data-predoza-game', $game, $lang, $title, $theme, $class);
    }

    public function hubElement(string $hub, ?string $lang = null, ?string $title = null, ?string $theme = null, ?string $class = null): string
    {
        return self::div('data-predoza-hub', $hub, $lang, $title, $theme, $class);
    }

    public function script(): string
    {
        return '<script async' . self::attributes([
            'src' => $this->scriptUrl,
            'data-auth-url' => $this->handoffUrl,
            'data-login-url' => $this->loginUrl,
            'data-register-url' => $this->registerUrl,
        ]) . '></script>';
    }

    private function withScript(string $html): string
    {
        if (!$this->scriptPrinted) {
            $this->scriptPrinted = true;
            $html .= "\n" . $this->script();
        }

        return $html;
    }

    private static function div(string $kind, string $id, ?string $lang, ?string $title, ?string $theme, ?string $class): string
    {
        return '<div' . self::attributes([
            'class' => $class,
            $kind => $id,
            'data-lang' => $lang,
            'data-title' => $title,
            'data-theme' => $theme,
        ]) . '></div>';
    }

    /**
     * @param array<string, string|null> $attributes
     */
    private static function attributes(array $attributes): string
    {
        $html = '';

        foreach ($attributes as $name => $value) {
            if ($value !== null && $value !== '') {
                $html .= ' ' . $name . '="' . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
            }
        }

        return $html;
    }
}
