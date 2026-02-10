<?php

namespace App\Http\Controllers;

use App\Models\Cloth;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClothController extends Controller
{

    public function index()
    {
        $clothes = Cloth::latest()->get();

        return Inertia::render('Clothes/Index', [
            'clothes' => $clothes
        ]);
    }
    public function create()
    {
        return Inertia::render('Clothes/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Cloth::create($request->all());

        return redirect()->route('clothes.index')
            ->with('success', 'Clothing item created successfully!');
    }
}
