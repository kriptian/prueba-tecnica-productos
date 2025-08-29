<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    // Muestra todos los carros
    public function index()
    {
        return Car::latest()->get();
    }

    // Guarda un carro nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'modelo' => 'required|string|max:4',
        ]);

        $car = Car::create($request->all());
        return response()->json($car, 201);
    }

    // Muestra un carro específico
    public function show(Car $car)
    {
        return $car;
    }

    // Actualiza un carro
    public function update(Request $request, Car $car)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'modelo' => 'required|string|max:4',
        ]);

        $car->update($request->all());
        return response()->json($car, 200);
    }

    // Borra un carro
    public function destroy(Car $car)
    {
        $car->delete();
        return response()->json(null, 204);
    }
}