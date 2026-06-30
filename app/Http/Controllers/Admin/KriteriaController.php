<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input("search");
        $kriterias = Criteria::withCount(["smartphoneScores"])
            ->when(
                $search,
                fn($q) => $q
                    ->where("name", "like", "%{$search}%")
                    ->orWhere("code", "like", "%{$search}%"),
            )
            ->orderBy("weight_order")
            ->paginate(10)
            ->withQueryString();

        return view("admin.kriteria.index", compact("kriterias", "search"));
    }

    public function create(): View
    {
        $nextOrder     = Criteria::max("weight_order") + 1;
        $nextCode      = "C" . (Criteria::count() + 1);
        $existingTotal = (float) Criteria::sum("weight"); // total bobot yang sudah ada
        return view("admin.kriteria.create", compact("nextOrder", "nextCode", "existingTotal"));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            "name"         => "required|string|max:100",
            "code"         => "required|string|max:20|unique:criteria,code",
            "type"         => "required|in:benefit,cost",
            "description"  => "nullable|string",
            "weight"       => "required|numeric|min:0|max:1",
            "weight_order" => "required|integer|min:0",
            "is_active"    => "nullable|boolean",
        ]);
        $data["is_active"] = $request->boolean("is_active", true);

        // Validasi: total bobot semua kriteria + bobot baru tidak boleh melebihi 1.00
        $currentTotal = (float) Criteria::sum("weight");
        $newTotal     = round($currentTotal + (float) $data["weight"], 10);

        if ($newTotal > 1.001) {
            return back()
                ->withInput()
                ->withErrors([
                    "weight" => "Bobot melebihi batas! Total bobot saat ini sudah " .
                                number_format($currentTotal * 100, 1) . "%. " .
                                "Sisa yang bisa ditambahkan: " .
                                number_format((1.0 - $currentTotal) * 100, 1) . "%.",
                ]);
        }

        Criteria::create($data);

        // Periksa apakah setelah ditambah total = 100%
        $finalTotal = (float) Criteria::sum("weight");
        $message    = "Kriteria berhasil ditambahkan.";
        if (abs($finalTotal - 1.0) > 0.001) {
            $message .= " ⚠ Total bobot saat ini " . number_format($finalTotal * 100, 1) .
                        "%. Pastikan total bobot = 100% agar perhitungan SAW akurat.";
        }

        return redirect()
            ->route("kriteria.index")
            ->with("success", $message);
    }

    public function show(Criteria $kriteria): View
    {
        $kriteria->loadCount("smartphoneScores");
        return view("admin.kriteria.show", compact("kriteria"));
    }

    public function edit(Criteria $kriteria): View
    {
        $existingTotal = (float) Criteria::where("id", "!=", $kriteria->id)->sum("weight");
        return view("admin.kriteria.edit", compact("kriteria", "existingTotal"));
    }

    public function update(
        Request $request,
        Criteria $kriteria,
    ): RedirectResponse {
        $data = $request->validate([
            "name"         => "required|string|max:100",
            "code"         => "required|string|max:20|unique:criteria,code," . $kriteria->id,
            "type"         => "required|in:benefit,cost",
            "description"  => "nullable|string",
            "weight"       => "required|numeric|min:0|max:1",
            "weight_order" => "required|integer|min:0",
            "is_active"    => "nullable|boolean",
        ]);
        $data["is_active"] = $request->boolean("is_active", true);

        // Validasi: total bobot kriteria lain + bobot baru tidak boleh melebihi 1.00
        $othersTotal = (float) Criteria::where("id", "!=", $kriteria->id)->sum("weight");
        $newTotal    = round($othersTotal + (float) $data["weight"], 10);

        if ($newTotal > 1.001) {
            return back()
                ->withInput()
                ->withErrors([
                    "weight" => "Bobot melebihi batas! Total bobot kriteria lain sudah " .
                                number_format($othersTotal * 100, 1) . "%. " .
                                "Maksimal bobot untuk kriteria ini: " .
                                number_format((1.0 - $othersTotal) * 100, 1) . "%.",
                ]);
        }

        $kriteria->update($data);

        // Periksa apakah setelah diupdate total = 100%
        $finalTotal = (float) Criteria::sum("weight");
        $message    = "Kriteria berhasil diperbarui.";
        if (abs($finalTotal - 1.0) > 0.001) {
            $message .= " ⚠ Total bobot saat ini " . number_format($finalTotal * 100, 1) .
                        "%. Pastikan total bobot = 100% agar perhitungan SAW akurat.";
        }

        return redirect()
            ->route("kriteria.index")
            ->with("success", $message);
    }

    public function destroy(Criteria $kriteria): RedirectResponse
    {
        if ($kriteria->smartphoneScores()->count() > 0) {
            return redirect()
                ->route("kriteria.index")
                ->with(
                    "error",
                    "Kriteria tidak dapat dihapus karena sudah memiliki data penilaian.",
                );
        }
        $kriteria->delete();
        return redirect()
            ->route("kriteria.index")
            ->with("success", "Kriteria berhasil dihapus.");
    }
}
