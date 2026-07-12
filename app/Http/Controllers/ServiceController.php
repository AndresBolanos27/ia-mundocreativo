<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Service::all());
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedules' => 'nullable|string',
            'payment_methods' => 'nullable|string',
            'methodology' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $service = new \App\Models\Service();
        $service->name = $validated['name'];
        $service->description = $validated['description'] ?? null;
        $service->schedules = $validated['schedules'] ?? null;
        $service->payment_methods = $validated['payment_methods'] ?? null;
        $service->methodology = $validated['methodology'] ?? null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $service->image_path = '/storage/' . $path;
        }

        $service->save();

        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = \App\Models\Service::findOrFail($id);
        if ($service->image_path) {
            $path = str_replace('/storage/', '', $service->image_path);
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }
        $service->delete();
        return response()->json(['status' => 'success']);
    }
}
