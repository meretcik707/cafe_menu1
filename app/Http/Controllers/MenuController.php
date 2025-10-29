<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class MenuController extends Controller
{
    //  Ähli menýular üçin esasy sahypa
    public function index(Request $request)
    {    

        
        $query = $request->input('search');
        $menuItems = MenuItem::query();

        if ($query) {
            $menuItems = $menuItems->where('name', 'like', "%{$query}%");
        }

        $menuItems = $menuItems->paginate(8);

        return view('menu.index', [
            'categories' => Category::all(),
            'menuItems' => $menuItems,
            'searchQuery' => $query,
        ]);
    }

    //Kategoriýa boýunça görkezmek
    public function show($id)
    {
        $categories = Category::all();
        $menuItems = MenuItem::where('category_id', $id)->paginate(6);
        return view('menu.index', compact('categories', 'menuItems'));
    }

    // Like goýmak
    public function like($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->increment('likes');
        return back();
    }

    // Menýu detallary
    public function detail($id)
    {
        $item = MenuItem::findOrFail($id);

        $relatedItems = MenuItem::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->take(4)
            ->get();

        $item->increment('views');

        return view('menu.detail', [
            'item' => $item,
            'relatedItems' => $relatedItems,
        ]);
    }

    //  Gözleg funksiýasy
    public function search(Request $request)
    {
        $query = $request->input('query');

        // Ilki ady ýa-da düşündirişi boýunça gözleýäris
        $menuItems = MenuItem::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->paginate(8);

        // Eger hiç zat tapylmasa — meňzeş adlary gözleýäris
        if ($menuItems->total() === 0) {
            $allItems = MenuItem::all();
            $filtered = $allItems->filter(function ($item) use ($query) {
                similar_text(strtolower($item->name), strtolower($query), $percent);
                return $percent >= 30;
            });

            // Collection paginasiýa bilen işlemeýär, şonuň üçin manual paginate
            $perPage = 8;
            $currentPage = request()->get('page', 1);
            $items = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values();

            $menuItems = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $filtered->count(),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }

        return view('menu.index', [
            'menuItems' => $menuItems,
            'categories' => Category::all(),
            'searchQuery' => $query,
        ]);
    }
}
