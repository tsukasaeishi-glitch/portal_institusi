<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\Request;

class SiteLinkController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(SiteLink::class, 'site_link');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $siteLinks = SiteLink::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('label', "%{$search}%")
                        ->orWhereLike('url', "%{$search}%");
                });
            })
            ->orderBy('order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', compact('siteLinks', 'search'));
    }

    public function create()
    {
        return view('admin.site-links.create');
    }

    public function store(SiteLinkRequest $request)
    {
        SiteLink::create([
            'label' => $request->label,
            'url' => $request->url,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink)
    {
        return view('admin.site-links.edit', compact('siteLink'));
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink)
    {
        $siteLink->update([
            'label' => $request->label,
            'url' => $request->url,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink)
    {
        $siteLink->delete();
        return redirect()->route('admin.site-links.index')->with('success', 'Tautan berhasil dihapus.');
    }
}
