<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index()
    {
        $cafes = Cafe::orderBy('visited_at', 'desc')->get();

        return view('cafes.index', compact('cafes'));
    }

    public function create()
    {
        return view('cafes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'visited_at' => 'required|date',
            'rating' => 'required|integer|between:1,5',
            'notes' => 'nullable|string|max:2000',
        ]);

        Cafe::create($validated);

        return redirect()->route('cafes.index')->with('success', '카페가 등록되었습니다!');
    }

    public function show(string $id)
    {
        $cafe = Cafe::findOrFail($id);

        return view('cafes.show', compact('cafe'));
    }

    public function edit(string $id)
    {
        $cafe = Cafe::findOrFail($id);

        return view('cafes.edit', compact('cafe'));
    }

    public function update(Request $request, string $id)
    {
        $cafe = Cafe::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'visited_at' => 'required|date',
            'rating' => 'required|integer|between:1,5',
            'notes' => 'nullable|string|max:2000',
        ]);

        $cafe->update($validated);

        return redirect()->route('cafes.show', $cafe)->with('success', '카페 정보가 수정되었습니다!');
    }

    public function destroy(string $id)
    {
        $cafe = Cafe::findOrFail($id);
        $cafe->delete();

        return redirect()->route('cafes.index')->with('success', '카페가 삭제되었습니다!');
    }
}
