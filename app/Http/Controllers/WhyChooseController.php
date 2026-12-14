<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\WhyChooseDataTable;
use App\Http\Requests\WhyChooseRequest;
use App\Models\WhyChoose;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WhyChooseController extends Controller
{
    public function index(WhyChooseDataTable $dataTable)
    {
        return $dataTable->render('pages.why-choose.index');
    }

    public function create(): View
    {
        $nextOrder = ((int) WhyChoose::max('urutan')) + 1;

        return view('pages.why-choose.create', compact('nextOrder'));
    }

    public function store(WhyChooseRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        WhyChoose::create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        alert()->success('Berhasil!', 'Item Mengapa Memilih UIS berhasil ditambahkan.');

        return redirect()->route('why-choose.index');
    }

    public function edit(WhyChoose $whyChoose): View
    {
        return view('pages.why-choose.edit', compact('whyChoose'));
    }

    public function update(WhyChooseRequest $request, WhyChoose $whyChoose): RedirectResponse
    {
        $validated = $request->validated();

        $whyChoose->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        alert()->success('Berhasil!', 'Item Mengapa Memilih UIS berhasil diperbarui.');

        return redirect()->route('why-choose.index');
    }

    public function destroy(WhyChoose $whyChoose): RedirectResponse
    {
        $whyChoose->delete();

        alert()->success('Berhasil!', 'Item Mengapa Memilih UIS berhasil dihapus.');

        return redirect()->route('why-choose.index');
    }
}
