<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TabunganQurban;
use App\Models\TabunganQurbanDetail;
use App\Models\User;
use Illuminate\Http\Request;

class TabunganQurbanController extends Controller
{
    public function index()
    {
        $tabungans = TabunganQurban::with('jamaah')->orderByDesc('id')->paginate(15);
        return view('admin.tabungan_qurban.index', compact('tabungans'));
    }

    public function create()
    {
        $jamaahs = User::orderBy('name')->get();
        return view('admin.tabungan_qurban.create', compact('jamaahs'));
    }

    public function store(Request $request)
    {
        TabunganQurban::create($this->validateData($request));
        return redirect()->route('admin.tabungan-qurban.index')->with('success', 'Tabungan qurban berhasil ditambahkan.');
    }

    public function show(TabunganQurban $tabunganQurban)
    {
        $tabunganQurban->load('jamaah', 'detail');
        return view('admin.tabungan_qurban.show', ['tabungan' => $tabunganQurban]);
    }

    public function edit(TabunganQurban $tabunganQurban)
    {
        $jamaahs = User::orderBy('name')->get();
        return view('admin.tabungan_qurban.edit', ['tabungan' => $tabunganQurban, 'jamaahs' => $jamaahs]);
    }

    public function update(Request $request, TabunganQurban $tabunganQurban)
    {
        $tabunganQurban->update($this->validateData($request));
        return redirect()->route('admin.tabungan-qurban.index')->with('success', 'Tabungan qurban berhasil diperbarui.');
    }

    public function destroy(TabunganQurban $tabunganQurban)
    {
        $tabunganQurban->detail()->delete();
        $tabunganQurban->delete();
        return redirect()->route('admin.tabungan-qurban.index')->with('success', 'Tabungan qurban berhasil dihapus.');
    }

    public function addSetoran(Request $request, TabunganQurban $tabunganQurban)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'metode' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
        $data['tabungan_id'] = $tabunganQurban->id;

        TabunganQurbanDetail::create($data);
        $tabunganQurban->increment('total_setoran', $data['nominal']);

        return redirect()->route('admin.tabungan-qurban.show', $tabunganQurban)->with('success', 'Setoran berhasil ditambahkan.');
    }

    public function destroyDetail(TabunganQurbanDetail $detail)
    {
        $tabungan = $detail->tabungan;
        $tabungan->decrement('total_setoran', $detail->nominal);
        $detail->delete();

        return redirect()->route('admin.tabungan-qurban.show', $tabungan)->with('success', 'Setoran berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'jamaah_id' => ['required', 'exists:users,id'],
            'tahun_qurban' => ['required', 'integer', 'min:2000'],
            'target_hewan' => ['nullable', 'string', 'max:100'],
            'target_nominal' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
        ]);
    }
}
