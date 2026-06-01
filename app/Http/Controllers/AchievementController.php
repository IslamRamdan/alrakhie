<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::all();
        return view('achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('achievements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_de' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'description_de' => 'required|string',
        ]);

        Achievement::create($request->all());

        return redirect()->route('achievements.index');
    }
    // 🔹 صفحة التعديل
    public function edit(Achievement $achievement)
    {
        return view('achievements.edit', compact('achievement'));
    }

    // 🔹 حفظ التعديل
    public function update(Request $request, Achievement $achievement)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_de' => 'required|string|max:255',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'description_de' => 'required|string',
        ]);

        $achievement->update($request->all());

        return redirect()->route('achievements.index')
            ->with('success', 'تم تعديل الإنجاز بنجاح');
    }
    // حذف الإنجاز
    public function destroy(Achievement $achievement)
    {
        $achievement->delete();

        return redirect()->route('achievements.index')
            ->with('success', 'تم حذف الإنجاز بنجاح');
    }
}
