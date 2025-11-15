<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;

class GuestController extends Controller
{
    public function create()
    {
        return view("guest.form");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "nama" => "required|string|max:255",
            "instansi" => "nullable|string|max:255",
            "keperluan" => "required|string|max:1000",
        ]);

        Guest::create($validated);

        return redirect()
            ->route("guest.form")
            ->with("success", "Terima kasih, data Anda sudah tercatat.");
    }
}
