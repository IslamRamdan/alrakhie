<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(10);
        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'title_ar' => 'required',
            'description_ar' => 'required',
            'title_en' => 'required',
            'description_en' => 'required',
            'title_de' => 'required',
            'description_de' => 'required',
        ]);

        News::create($request->all());

        return redirect()->route('news.index')->with('success', 'News created successfully');
    }

    public function edit(News $news)
    {
        return view('news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'date' => 'required|date',
            'title_ar' => 'required',
            'description_ar' => 'required',
            'title_en' => 'required',
            'description_en' => 'required',
            'title_de' => 'required',
            'description_de' => 'required',
        ]);

        $news->update($request->all());

        return redirect()->route('news.index')->with('success', 'News updated successfully');
    }

    public function show(News $news)
    {
        return view('news.show', compact('news'));
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'News deleted successfully');
    }
}
