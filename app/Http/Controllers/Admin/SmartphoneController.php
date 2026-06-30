<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Smartphone;
use App\Models\Criteria;
use App\Models\SmartphoneScore;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SmartphoneController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $brand  = $request->input('brand');
        $status = $request->input('status');

        $brands = Smartphone::withTrashed()->distinct()->pluck('brand')->sort()->values();

        $smartphones = Smartphone::withTrashed()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%"))
            ->when($brand && $brand !== 'all', fn($q) => $q->where('brand', $brand))
            ->when($status && $status !== 'all', fn($q) => $q->where('status', $status))
            ->withCount('scores')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.smartphone.index', compact('smartphones', 'search', 'brand', 'status', 'brands'));
    }

    public function create(): View
    {
        $criterias = Criteria::active()->get();
        return view('admin.smartphone.create', compact('criterias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'brand'         => 'required|string|max:50',
            'release_year'  => 'nullable|string|max:10',
            'description'   => 'nullable|string',
            'shopee_url'    => 'nullable|url|max:500',
            'tokopedia_url' => 'nullable|url|max:500',
            'status'        => 'required|in:active,inactive',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'scores'        => 'nullable|array',
            'scores.*'      => 'nullable|numeric|min:0',
        ]);

        $data['created_by'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('smartphones', 'public');
        }

        DB::transaction(function () use ($data, $request) {
            $smartphone = Smartphone::create($data);

            // Simpan nilai kriteria jika ada yang diisi
            $scores = $request->input('scores', []);
            foreach ($scores as $criteriaId => $score) {
                if ($score !== null && $score !== '') {
                    SmartphoneScore::updateOrCreate(
                        ['smartphone_id' => $smartphone->id, 'criteria_id' => (int) $criteriaId],
                        ['score' => (float) $score, 'scored_by' => Auth::id()]
                    );
                }
            }
        });

        return redirect()->route('smartphone.index')
            ->with('success', 'Smartphone berhasil ditambahkan beserta nilai kriteria.');
    }

    public function show(Smartphone $smartphone): View
    {
        $smartphone->load(['scores.criteria', 'creator', 'sawResult']);
        return view('admin.smartphone.show', compact('smartphone'));
    }

    public function edit(Smartphone $smartphone): View
    {
        $criterias   = Criteria::active()->get();
        $scoreLookup = $smartphone->scores->pluck('score', 'criteria_id')->toArray();
        return view('admin.smartphone.edit', compact('smartphone', 'criterias', 'scoreLookup'));
    }

    public function update(Request $request, Smartphone $smartphone): RedirectResponse
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'brand'         => 'required|string|max:50',
            'release_year'  => 'nullable|string|max:10',
            'description'   => 'nullable|string',
            'shopee_url'    => 'nullable|url|max:500',
            'tokopedia_url' => 'nullable|url|max:500',
            'status'        => 'required|in:active,inactive',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'scores'        => 'nullable|array',
            'scores.*'      => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($smartphone->image) {
                Storage::disk('public')->delete($smartphone->image);
            }
            $data['image'] = $request->file('image')->store('smartphones', 'public');
        }

        DB::transaction(function () use ($data, $request, $smartphone) {
            $smartphone->update($data);

            // Update nilai kriteria
            $scores = $request->input('scores', []);
            foreach ($scores as $criteriaId => $score) {
                if ($score !== null && $score !== '') {
                    SmartphoneScore::updateOrCreate(
                        ['smartphone_id' => $smartphone->id, 'criteria_id' => (int) $criteriaId],
                        ['score' => (float) $score, 'scored_by' => Auth::id()]
                    );
                }
            }
        });

        return redirect()->route('smartphone.index')
            ->with('success', 'Smartphone berhasil diperbarui beserta nilai kriteria.');
    }

    public function destroy(Smartphone $smartphone): RedirectResponse
    {
        $smartphone->delete();
        return redirect()->route('smartphone.index')
            ->with('success', 'Smartphone berhasil dihapus.');
    }
}
