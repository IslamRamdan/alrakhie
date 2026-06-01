<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    //
    public function index()
    {
        $partners = Partner::orderBy('created_at', 'desc')->paginate(10);
        return view('partners.index', compact('partners'));
    }


    public function create()
    {
        return view('partners.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048', // max 2MB
        ]);


        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('partners', $filename, 'public');
            $data['logo'] = $path;
        }


        Partner::create($data);


        return redirect()->route('partners.index')->with('success', 'تم إضافة الشريك بنجاح');
    }


    public function edit(Partner $partner)
    {
        return view('partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // احذف القديم إن وُجد
            if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
                Storage::disk('public')->delete($partner->logo);
            }

            // احفظ الصورة الجديدة
            $file = $request->file('logo');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('partners', $filename, 'public');
            $data['logo'] = $path;
        }

        $partner->update($data);

        return redirect()->route('partners.index')->with('success', 'تم تحديث بيانات الشريك');
    }



    public function destroy(partner $partner)
    {
        if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();
        return redirect()->route('partners.index')->with('success', 'تم حذف الشريك');
    }
}
