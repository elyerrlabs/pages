<?php
namespace Pages\App\Support;

final class Sitemap extends \Pages\Vendor\Spatie\Sitemap\Sitemap
{
    /**
     * Render
     * @return string
     */
    public function render(): string
    {
        $tags = collect($this->tags)->unique('url')->filter();
        $stylesheetUrl = $this->stylesheetUrl;
        return view('Pages::sitemap.sitemap')->with(compact('tags', 'stylesheetUrl'))->render();
    }
}
