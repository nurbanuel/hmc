<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegulationController extends Controller
{
    public function index(Request $request): View
    {
        $term = mb_substr($request->string('q')->trim()->toString(), 0, 100);
        $category = $request->string('kategori')->toString();

        return view('site.regulations.index', [
            'regulations' => Regulation::active()->search($term, $category)->paginate(10)->withQueryString(),
            'categories' => Regulation::where('is_active', true)->distinct()->orderBy('category')->pluck('category'),
            'term' => $term,
            'category' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        return view('site.regulations.show', [
            'regulation' => Regulation::active()->where('slug', $slug)->firstOrFail(),
            'canRead' => (bool) Auth::guard('member')->user()?->isActive(),
        ]);
    }
}
