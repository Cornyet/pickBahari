<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warteg;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD warteg mitra untuk admin. */
class WartegController extends Controller
{
    public function index()
    {
        return view('admin.wartegs.index', ['wartegs' => Warteg::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.wartegs.form', ['warteg' => new Warteg(['is_open' => true])]);
    }

    public function store(Request $request)
    {
        $warteg = Warteg::create($this->validated($request));

        return redirect()->route('admin.wartegs.index')->with('status', "{$warteg->name} ditambahkan.");
    }

    public function edit(Warteg $warteg)
    {
        return view('admin.wartegs.form', ['warteg' => $warteg]);
    }

    public function update(Request $request, Warteg $warteg)
    {
        $warteg->update($this->validated($request, $warteg));

        return redirect()->route('admin.wartegs.index')->with('status', "{$warteg->name} diperbarui.");
    }

    public function destroy(Warteg $warteg)
    {
        $warteg->delete();

        return redirect()->route('admin.wartegs.index')->with('status', "{$warteg->name} dihapus.");
    }

    private function validated(Request $request, ?Warteg $warteg = null): array
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('wartegs', 'name')->ignore($warteg)],
            'area'        => 'required|string|max:100',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:24|regex:/^[+0-9 ()-]{8,24}$/',
            'latitude'    => 'required|numeric|between:-90,90',
            'longitude'   => 'required|numeric|between:-180,180',
            'is_open'     => 'boolean',
        ], [
            'name.unique' => 'Sudah ada warteg dengan nama ini.',
        ]);
        $data['is_open'] = $request->boolean('is_open');

        return $data;
    }
}
