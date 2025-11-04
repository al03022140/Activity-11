<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoboticsKit;

class RoboticsKitController extends Controller
{
    // Lista los kits en formato JSON como se ve en la imagen
    public function index()
    {
        $kits = RoboticsKit::all();

        return response()->json($kits);
    }

    // Crea un kit y maneja carga de imagen moviéndola a public/robotics-kits, luego redirige a robotics.index
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:4096',
        ]);

        $kit = RoboticsKit::create([
            'name' => $request->name,
        ]);

        if ($request->file('image')) {
            $archivo = $request->file('image');
            $nombreArchivo = $kit->id . '-' . $archivo->getClientOriginalName();
            $archivo->move(public_path('robotics-kits'), $nombreArchivo);
        }

        return redirect()->route('robotics.index');
    }

    // Muestra detalles del kit con cursos relacionados y retorna la vista robotics.show
    public function show(string $id)
    {
        $kit = RoboticsKit::with('courses')->find($id);
        return view('robotics.show', compact('kit'));
    }
}
