<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grammage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GrammageController extends Controller
{
    public function index(): View
    {
        return view('admin.grammages.index', [
            'grammages' => Grammage::query()
                ->withCount('products')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.grammages.form', [
            'grammage' => new Grammage(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Grammage::query()->create($this->validateData($request));

        return redirect()
            ->route('admin.grammages.index')
            ->with('success', 'Gramatur berhasil ditambahkan.');
    }

    public function edit(Grammage $grammage): View
    {
        return view('admin.grammages.form', [
            'grammage' => $grammage,
        ]);
    }

    public function update(Request $request, Grammage $grammage): RedirectResponse
    {
        $grammage->update($this->validateData($request, $grammage));

        return redirect()
            ->route('admin.grammages.index')
            ->with('success', 'Gramatur berhasil diperbarui.');
    }

    public function destroy(Grammage $grammage): RedirectResponse
    {
        $grammage->delete();

        return redirect()
            ->route('admin.grammages.index')
            ->with('success', 'Gramatur berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Grammage $grammage = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $label = trim($request->string('label')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($label), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', Rule::unique('grammages', 'slug')->ignore($grammage?->id)],
            'label' => ['required', 'string', 'max:64'],
            'label_en' => ['nullable', 'string', 'max:64'],
            'grams' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $labelEn = trim((string) ($validated['label_en'] ?? ''));

        return [
            'slug' => $validated['slug'],
            'label' => $validated['label'],
            'label_en' => $labelEn !== '' ? $labelEn : null,
            'grams' => isset($validated['grams']) ? (int) $validated['grams'] : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
