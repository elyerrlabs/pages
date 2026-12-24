<?php

namespace Pages\App\Support;

final class SitemapIndex extends \Pages\Vendor\Spatie\Sitemap\SitemapIndex
{

    /**
     * Render
     * @return string
     */
    public function render(): string
    {
        $tags = $this->tags;
        $stylesheetUrl = $this->stylesheetUrl;

        return view('Pages::sitemap.sitemapIndex.index')
            ->with(compact('tags', 'stylesheetUrl'))
            ->render();
    }
}
