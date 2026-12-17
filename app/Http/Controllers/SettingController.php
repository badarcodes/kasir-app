<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = StoreSetting::current();
        $databaseName = DB::connection()->getDatabaseName();

        return view('settings.index', compact('setting', 'databaseName'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'store_phone' => ['nullable', 'string', 'max:30'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
            'receipt_paper_size' => ['required', 'in:58mm,80mm'],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'receipt_paper_size.in' => 'Ukuran kertas nota harus 58mm atau 80mm.',
        ]);

        $setting = StoreSetting::query()->first();

        if ($setting) {
            $setting->update($validated);
        } else {
            StoreSetting::query()->create($validated);
        }

        return redirect()
            ->route('settings.index')
            ->with('status', 'Pengaturan toko berhasil disimpan.');
    }

    public function backup(DatabaseBackupService $backupService): Response
    {
        $databaseName = DB::connection()->getDatabaseName() ?: 'kasir_toko';
        $filename = 'backup_'.$databaseName.'_'.now()->format('Ymd_His').'.sql';
        $sqlContent = $backupService->generateSqlDump();

        return response($sqlContent, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
