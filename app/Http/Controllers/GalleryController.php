<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('gallery.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('gallery', $filename, 'public');
            $data['image'] = $path;
        }

        Gallery::create($data);

        return redirect()->route('gallery.index')->with('success', 'تم إضافة الصورة للمعرض');
    }

    public function edit(Gallery $gallery)
    {
        return view('gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }

            $file = $request->file('image');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('gallery', $filename, 'public');
            $data['image'] = $path;
        }

        $gallery->update($data);

        return redirect()->route('gallery.index')->with('success', 'تم تحديث بيانات الصورة');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'تم حذف الصورة من المعرض');
    }


    public function save(Request $request)
    {
        $request->validate([
            'video_url' => 'nullable|url',
            'title_ar' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'title_de' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:20',
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'phone3' => 'nullable|string|max:20',
            'phone4' => 'nullable|string|max:20',
            'email1' => 'nullable|email|max:255',
            'email2' => 'nullable|email|max:255',
        ]);

        Video::updateOrCreate(
            ['id' => 1], // سيضمن وجود فيديو واحد فقط
            [
                'video_url' => $request->video_url,
                'title_ar' => $request->title_ar,
                'title_en' => $request->title_en,
                'title_de' => $request->title_de,
                'whatsapp_number' => $request->whatsapp_number,
                'phone1' => $request->phone1,
                'phone2' => $request->phone2,
                'phone3' => $request->phone3,
                'phone4' => $request->phone4,
                'email1' => $request->email1,
                'email2' => $request->email2,
            ]
        );

        return back()->with('success', 'تم تحديث الفيديو بنجاح');
    }
}
