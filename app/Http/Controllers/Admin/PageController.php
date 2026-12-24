<?php

namespace Pages\App\Http\Controllers\Admin;

use App\Http\Controllers\WebController;
use Pages\App\Jobs\SitemapIndexJob;
use Pages\App\Services\PageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Pages\App\Models\Page;
use Pages\App\Repositories\PageRepository;
use Pages\App\Rules\UniqueTranslation;

final class PageController extends WebController
{

    public function __construct(protected PageService $pageService)
    {
        parent::__construct();
        $this->middleware('userCanAny:developer:content-pages:full,developer:content-pages:view')->only('index', 'show', 'edit');
        $this->middleware('userCanAny:developer:content-pages:full,developer:content-pages:create')->only('store', 'generateSitemapFile');
        $this->middleware('userCanAny:developer:content-pages:full,developer:content-pages:update')->only('update');
        $this->middleware('userCanAny:developer:content-pages:full,developer:content-pages:destroy')->only('destroy');
    }

    /**
     * Index
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $pages = $this->pageService->search($request);
        $pages = $pages->orderBy('updated_at', 'desc')->paginate(15);

        return view('Pages::admin.pages.pages', compact('pages'), [
            'routes' => resolveInertiaRoutes(config('menus.pages_builder'))
        ]);
    }

    /**
     * Store new page
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $pageId = $page->id ?? null;

        $this->validate($request, [
            'name' => ['required', new UniqueTranslation(new Page())],
            'slug' => [
                function ($attribute, $value, $fail) use ($pageId) {
                    $query = app(PageRepository::class)->query();

                    if ($pageId) {
                        $query->where('id', '!=', $pageId);
                    }

                    if (empty($value)) {
                        $exists = $query
                            ->where(function ($q) {
                                $q->whereNull('slug')
                                    ->orWhere('slug', '');
                            })
                            ->exists();

                        if ($exists) {
                            $fail('Only one page without a slug (landing page) is allowed.');
                        }

                        return;
                    }

                    if ($query->where('slug', $value)->exists()) {
                        $fail('The slug has already been taken.');
                    }
                }
            ]
        ]);

        $page = $this->pageService->create($request->toArray());

        return redirect()->route('module.pages.admin.pages.edit', ['page' => $page->id])->with('status', __('Page creation successfully'));
    }

    /**
     * Page preview on dev mode
     * @param string $id
     * @return \Illuminate\Http\Response
     */
    public function show(string $id)
    {
        $page = $this->pageService->edit($id);

        try {

            return response(view()->file($page->path)->render());

        } catch (\Throwable $e) {

            return $this->pageService->renderDraftError($e, $page);
        }
    }

    /**
     * edit page
     * @param string $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(string $id)
    {
        $page = $this->pageService->edit($id);

        return view('Pages::admin.pages.edit', compact('page'), [
            'routes' => resolveInertiaRoutes(config('menus.pages_builder')),
            'edit' => route("module.pages.admin.pages.edit", [
                'page' => $page->id
            ])
        ]);
    }


    /**
     * update
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'name' => ['required', new UniqueTranslation(new Page(), $id)],
            'slug' => [
                function ($attribute, $value, $fail) use ($id) {
                    $query = DB::table('content_pages');

                    if ($id) {
                        $query->where('id', '!=', $id);
                    }

                    if (empty($value)) {
                        $exists = $query
                            ->where(function ($q) {
                                $q->whereNull('slug')
                                    ->orWhere('slug', '');
                            })
                            ->exists();

                        if ($exists) {
                            $fail('Only one page without a slug (landing page) is allowed.');
                        }

                        return;
                    }

                    if ($query->where('slug', $value)->exists()) {
                        $fail('The slug has already been taken.');
                    }
                }
            ]
        ]);

        $this->pageService->update($id, $request->toArray());

        return back()->with('status', __('Page saved successfully'));
    }

    /**
     * Delete 
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(string $id)
    {
        $this->pageService->delete($id);

        return redirect()->route('module.pages.admin.pages.index')->with('status', __('Page deleted successfully'));
    }

    /**
     * generate sitemap index
     * @return \Illuminate\Http\RedirectResponse
     */
    public function generateSitemapFile()
    {
        SitemapIndexJob::dispatch();
        //app(PageService::class)->indexPages();
        return back()->with('status', __('Sitemap index has been generating'));
    }

    /**
     * Reset
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(string $id)
    {
        $this->pageService->reset($id);

        return redirect()->route('module.pages.admin.pages.edit', ['page' => $id])
            ->with('status', __('Page reseted successfully'));
    }
}
