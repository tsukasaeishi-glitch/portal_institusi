<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteLinkRequest;
use App\Models\SiteLink;

class SiteLinkController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(SiteLink::class, 'site_link');
    }

    public function index()
    {
        $siteLinks = SiteLink::orderBy('order')->get();
        return view('welcome', compact('siteLinks'));
    }

    public function create()
    {
        return view('welcome');
    }

    public function store(SiteLinkRequest $request)
    {
        SiteLink::create([
            'label' => $request->label,
            'url' => $request->url,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.site-links.index');
    }

    public function edit(SiteLink $siteLink)
    {
        return view('welcome', compact('siteLink'));
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink)
    {
        $siteLink->update([
            'label' => $request->label,
            'url' => $request->url,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.site-links.index');
    }

    public function destroy(SiteLink $siteLink)
    {
        $siteLink->delete();
        return redirect()->route('admin.site-links.index');
    }
}
