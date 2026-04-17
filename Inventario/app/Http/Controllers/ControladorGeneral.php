<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistrarRequest;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\IniciarSesionRequest;
use App\Models\Inventario;
use App\Http\Requests\InventarioRequest;

class ControladorGeneral extends Controller
{
    // Funciones para iniciar sesion
    public function iniciar_sesion() {
        return view ('app.iniciar_sesion');
    }

    public function inicio_sesion(IniciarSesionRequest $request) {
        $credenciales = [
            'email' => $request->email, 
            'password' => $request->password
        ];

        if (Auth::attempt($credenciales)) {
            return redirect()->route('index');
        } else {
            return redirect()->route('iniciar_sesion')->with('mensaje_error', 'Correo electrónico o contraseña incorrectos');
        }
    }

    // Funciones para registrarse
    public function registrar() {
        return view('app.registrar');
    }

    public function registro(RegistrarRequest $request) {
        $registro = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]); 

        return redirect()->route('iniciar_sesion');
    }

    // Funcion para index
    public function index() {
        return view('app.index');
    }

    // Funcion para agregar productos
    public function agregar_producto(InventarioRequest $request) {
        $crear_producto = Inventario::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'usuarioId' => auth()->id()
        ]);

        return redirect()->route('index')->with('mensaje_exito', 'Producto agregado con éxito');
    }

    // Funcion para leer los productos
    public function leer_productos() {
        $productos = Inventario::all();
        return view('app.productos', compact('productos'));
    }

    // Funciones para modificar producto
    public function modificar_producto($id) {
        $producto = Inventario::findOrFail($id);

        return view('app.modificar_producto', compact('producto'));
    }

    public function producto_modificado(InventarioRequest $request, $id) {
        $producto = Inventario::findOrFail($id);

        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock
        ]);

        return redirect()->route('index');
    }

    // Funcion para eliminar producto
    public function eliminar_producto($id) {
        Inventario::destroy($id);
        return redirect()->route('index');
    }
}
