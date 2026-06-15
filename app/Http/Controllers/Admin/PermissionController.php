<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.permission.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.permission.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|unique:permissions,name",
        ]);
        $permission = Permission::create($data);
        session()->flash("swal", [
            "icon" => "success",
            "title" => "Permiso creado correctamente",
            "text" => "El permiso se ha creado correctamente"
        ]);
        return redirect()->route('admin.permissions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        return view('admin.permission.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        return view('admin.permission.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $data = $request->validate([
            "name" => "required|unique:permissions,name".$permission->id,
        ]);
        $permission->update($data);
        session()->flash("swal", [
            "icon" => "success",
            "title" => "Permiso modificado correctamente",
            "text" => "El permiso se ha modificado correctamente"
        ]);
        return redirect()->route('admin.permissions.edit', compact('permission'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        session()->flash("swal", [
            "icon" => "success",
            "title" => "Permiso eliminado correctamente",
        ]);
    }
}
