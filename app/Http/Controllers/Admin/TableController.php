<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        return view('admin.tables.index', [
            'tables' => DiningTable::latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:20', 'unique:tables,table_number'],
            'name' => ['nullable', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['qr_token'] = Str::random(64);
        DiningTable::create($data);

        return back()->with('success', 'Meja dan QR token berhasil dibuat.');
    }

    public function update(Request $request, DiningTable $table): RedirectResponse
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:20', 'unique:tables,table_number,'.$table->id],
            'name' => ['nullable', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $table->update($data);

        return back()->with('success', 'Meja diperbarui.');
    }

    public function regenerate(DiningTable $table): RedirectResponse
    {
        $table->update(['qr_token' => Str::random(64)]);

        return back()->with('success', 'QR token baru berhasil dibuat.');
    }

    public function destroy(DiningTable $table): RedirectResponse
    {
        if ($table->orders()->exists()) {
            return back()->withErrors(['delete' => 'Meja tidak dapat dihapus karena memiliki histori pesanan.']);
        }
        $table->delete();

        return back()->with('success', 'Meja dihapus.');
    }

    public function download(DiningTable $table, QrCodeService $qr)
    {
        return response($qr->svg($table), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="meja-'.$table->table_number.'.svg"',
        ]);
    }

    public function print(DiningTable $table, QrCodeService $qr)
    {
        return response(view('admin.qr-print', [
            'table' => $table,
            'svg' => $qr->svg($table),
        ]));
    }
}
