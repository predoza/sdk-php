<?php

declare(strict_types=1);

namespace Predoza\Laravel\View;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Predoza\Embed\EmbedSnippet;

/**
 * <x-predoza-hub hub="hb_K3v9QwLm" />: the hub's element, with embed.js after the first game or hub of the page.
 * The hub follows the app's locale unless lang is given.
 */
class Hub extends Component
{
    public function __construct(
        private EmbedSnippet $snippet,
        public string $hub,
        public ?string $lang = null,
        public ?string $title = null,
        public ?string $theme = null,
        public ?string $class = null,
    ) {
    }

    // Htmlable, not a string: Laravel compiles a returned string as Blade, which would run attribute values as code
    public function render(): Htmlable
    {
        return new HtmlString($this->snippet->renderHub($this->hub, $this->lang ?? App::getLocale(), $this->title, $this->theme, $this->class));
    }
}
