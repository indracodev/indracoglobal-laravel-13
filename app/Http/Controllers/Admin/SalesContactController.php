<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesContact;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalesContactController extends Controller
{
    public function index(): View
    {
        $contacts = SalesContact::query()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.sales-contacts.index', [
            'contacts' => $contacts,
        ]);
    }

    public function create(): View
    {
        return view('admin.sales-contacts.form', [
            'salesContact' => new SalesContact([
                'group' => SalesContact::GROUP_DOMESTIC,
                'is_foreign_term' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        SalesContact::query()->create($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.sales-contacts.index')
            ->with('success', 'Kontak penjualan berhasil ditambahkan.');
    }

    public function edit(SalesContact $salesContact): View
    {
        return view('admin.sales-contacts.form', [
            'salesContact' => $salesContact,
        ]);
    }

    public function update(Request $request, SalesContact $salesContact): RedirectResponse
    {
        $validated = $this->validateData($request);
        $salesContact->update($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.sales-contacts.index')
            ->with('success', 'Kontak penjualan berhasil diperbarui.');
    }

    public function destroy(SalesContact $salesContact): RedirectResponse
    {
        $salesContact->delete();
        SiteData::clearCache();

        return redirect()
            ->route('admin.sales-contacts.index')
            ->with('success', 'Kontak penjualan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        $request->merge([
            'email' => strtolower(trim($request->string('email')->toString())),
        ]);

        $validated = $request->validate([
            'group' => ['required', 'string', Rule::in(array_keys(SalesContact::GROUP_LABELS))],
            'label' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'is_foreign_term' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'group' => $validated['group'],
            'label' => trim($validated['label']),
            'email' => $validated['email'],
            'is_foreign_term' => $request->boolean('is_foreign_term'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
