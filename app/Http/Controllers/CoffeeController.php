<?php

namespace App\Http\Controllers;

use App\Models\Coffee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoffeeController extends Controller
{
    public function index()
    {
        $coffees = Coffee::all();
        return view('coffee.index', compact('coffees'));
    }

    public function create()
    {
        return view('coffee.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('coffees', 'public');
        }

        Coffee::create([
            'name' => $request->name,
            'image' => $imagePath,
            'description' => $request->description
        ]);

        return redirect()->route('coffee.index')
            ->with('success', 'Coffee berhasil ditambahkan');
    }

    public function edit(Coffee $coffee)
    {
        return view('coffee.edit', compact('coffee'));
    }

    public function update(Request $request, Coffee $coffee)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable'
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {
            // hapus gambar lama (kalau ada)
            if ($coffee->image) {
                Storage::disk('public')->delete($coffee->image);
            }

            $data['image'] = $request->file('image')->store('coffees', 'public');
        }

        $coffee->update($data);

        return redirect()->route('coffee.index')
            ->with('success','Data coffee berhasil diupdate');
    }

    public function destroy(Coffee $coffee)
    {
        if ($coffee->image) {
            Storage::disk('public')->delete($coffee->image);
        }

        $coffee->delete();

        return redirect()->route('coffee.index')
            ->with('success','Data coffee berhasil dihapus');
    }
}
