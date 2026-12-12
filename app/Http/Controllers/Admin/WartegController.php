<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warteg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WartegController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.wartegs.index', ['wartegs' => Warteg::whereKey($request->user()->warteg_id)->get()]);
    }

    public function create()
    {
        abort_if(Auth::check(), 403);

        return view('admin.wartegs.form', ['warteg' => new Warteg(['is_open' => true])]);
    }

    public function store(Request $request)
    {
        abort_if(Auth::check(), 403);
        $credentials = $request->validate([
            'username' => ['required', 'alpha_dash:ascii', 'min:3', 'max:40', Rule::unique('users', 'name')],
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);
        $data = $this->validated($request);
        $admin = DB::transaction(function () use ($credentials, $data) {
            $warteg = Warteg::create($data);
            $admin = new User;
            $admin->forceFill([
                'name' => $credentials['username'],
                'email' => strtolower($credentials['username']).'@mitra.pickbahari.local',
                'password' => $credentials['password'],
                'is_admin' => true,
                'warteg_id' => $warteg->id,
            ])->save();

            return $admin;
        });

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.wartegs.index')->with('status', 'Akun dan cabang warteg sudah dibuat.');
    }

    public function edit(Request $request, Warteg $warteg)
    {
        abort_unless((int) $request->user()->warteg_id === $warteg->id, 404);

        return view('admin.wartegs.form', ['warteg' => $warteg]);
    }

    public function update(Request $request, Warteg $warteg)
    {
        abort_unless((int) $request->user()->warteg_id === $warteg->id, 404);
        $warteg->update($this->validated($request, $warteg));

        return redirect()->route('admin.wartegs.index')->with('status', "{$warteg->name} diperbarui.");
    }

    public function setOpeningStatus(Request $request, Warteg $warteg)
    {
        abort_unless((int) $request->user()->warteg_id === $warteg->id, 404);
        $data = $request->validate(['is_open' => 'required|boolean']);
        $warteg->update(['is_open' => (bool) $data['is_open']]);

        return redirect()->route('admin.wartegs.index')->with('status', $warteg->is_open
            ? 'Cabang dibuka dan siap menerima pesanan.'
            : 'Cabang ditutup dan pesanan baru dihentikan.');
    }

    private function validated(Request $request, ?Warteg $warteg = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('wartegs', 'name')->ignore($warteg)],
            'area' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:24|regex:/^[+0-9 ()-]{8,24}$/',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_open' => 'boolean',
        ]);

        return [...$data, 'is_open' => $request->boolean('is_open')];
    }
}
