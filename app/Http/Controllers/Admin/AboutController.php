<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::first() ?? new About();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::first() ?? new About();

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            if ($about->image_path) Storage::disk('public')->delete($about->image_path);
            $data['image_path'] = $request->file('image')->store('about', 'public');
        }

        if (!$about->exists) {
            About::create($data);
        } else {
            $about->update($data);
        }

        return redirect()->back()->with('success', 'Sobre nós atualizado com sucesso.');
    }
}
