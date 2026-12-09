<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function loginForm()
    {
        return Auth::user()?->is_admin ? redirect()->route('admin.orders') : view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|max:100',
        ], [
            'username.required' => 'Isi username.',
            'password.required' => 'Isi password.',
        ]);

        if (! Auth::attempt(['name' => $credentials['username'], 'password' => $credentials['password'], 'is_admin' => true])) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.orders'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function orders(Request $request)
    {
        $filter = $request->query('status', 'aktif');
        if ($filter !== 'aktif' && ! in_array($filter, Order::FLOW, true)) {
            $filter = 'aktif';
        }

        $counts = Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $query = Order::query();
        if ($filter === 'aktif') {
            // Antrean: yang paling lama menunggu ada di atas.
            $query->where('status', '!=', 'selesai')->orderBy('created_at')->orderBy('id');
        } else {
            $query->where('status', $filter)->orderByDesc('created_at')->orderByDesc('id');
        }

        $tabs = ['aktif' => ['Aktif', $counts->except('selesai')->sum()]];
        foreach (Order::FLOW as $status) {
            $tabs[$status] = [Order::labelFor($status, 'pickup'), (int) ($counts[$status] ?? 0)];
        }
        // "Siap" mencakup siap diambil dan siap diantar.
        $tabs['siap'][0] = 'Siap';

        return view('admin.orders', [
            'orders' => $query->limit(100)->get(),
            'filter' => $filter,
            'tabs'   => $tabs,
        ]);
    }

    public function advance(Request $request, Order $order)
    {
        $next = $order->nextStatus();
        abort_unless($next, 422, 'Pesanan ini sudah selesai.');

        $order->update(['status' => $next]);

        return back()->with('status', "{$order->number}: {$order->statusLabel()}.");
    }
}
