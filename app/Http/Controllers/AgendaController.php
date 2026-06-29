<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::latest()->paginate(10);
        return view('agendas.index', compact('agendas'));
    }

    public function create()
    {
        return view('agendas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_label' => 'nullable|string|max:50',
            'type_value' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'time' => 'nullable|string|max:100',
            'media' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480', // Max 20MB
        ]);

        $data = $request->except('media');

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $extension = $file->getClientOriginalExtension();
            $path = $file->store('agendas', 'public');
            
            $data['media_path'] = $path;
            
            if (in_array(strtolower($extension), ['mp4', 'mov', 'avi'])) {
                $data['media_type'] = 'video';
            } else {
                $data['media_type'] = 'image';
            }
        }

        Agenda::create($data);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('agendas.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_label' => 'nullable|string|max:50',
            'type_value' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'time' => 'nullable|string|max:100',
            'media' => 'nullable|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480',
        ]);

        $data = $request->except('media');

        if ($request->hasFile('media')) {
            // Hapus media lama jika ada
            if ($agenda->media_path && Storage::disk('public')->exists($agenda->media_path)) {
                Storage::disk('public')->delete($agenda->media_path);
            }

            $file = $request->file('media');
            $extension = $file->getClientOriginalExtension();
            $path = $file->store('agendas', 'public');
            
            $data['media_path'] = $path;
            
            if (in_array(strtolower($extension), ['mp4', 'mov', 'avi'])) {
                $data['media_type'] = 'video';
            } else {
                $data['media_type'] = 'image';
            }
        }

        $agenda->update($data);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        if ($agenda->media_path && Storage::disk('public')->exists($agenda->media_path)) {
            Storage::disk('public')->delete($agenda->media_path);
        }
        
        $agenda->delete();

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil dihapus.');
    }
}
