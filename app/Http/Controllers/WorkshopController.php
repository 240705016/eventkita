<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Workshop::with('category')->latest();

        if ($request->filled('search')) {
            $kw = $request->search;

            $query->where(fn($q) =>
                $q->where('title', 'like', "%{$kw}%")
                  ->orWhere('speaker', 'like', "%{$kw}%")
            );
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $workshops = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('workshops.index', compact('workshops', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('workshops.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'code' => ['required', 'string', 'max:30', 'unique:workshops,code'],
            'title' => ['required', 'string', 'max:200'],
            'speaker' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'quota' => ['required', 'integer', 'min:0'],
        ]);

        Workshop::create($data);

        return redirect()->route('workshops.index')
            ->with('success', 'Workshop berhasil ditambahkan.');
    }

    public function edit(Workshop $workshop)
    {
        $categories = Category::orderBy('name')->get();

        return view('workshops.edit', compact('workshop', 'categories'));
    }

    public function destroy(Workshop $workshop)
{
    // Cek apakah workshop memiliki riwayat pendaftaran
    if ($workshop->registrations()->exists()) {
        return redirect()
            ->route('workshops.index')
            ->with('error', 'Workshop tidak dapat dihapus karena memiliki riwayat pendaftaran.');
    }

    $workshop->delete();

    return redirect()
        ->route('workshops.index')
        ->with('success', 'Workshop berhasil dihapus.');
}
}