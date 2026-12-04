<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransaccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('welcome');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('welcome');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaccion $transaccion): View
    {
        return view('welcome', compact('transaccion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaccion $transaccion): View
    {
        return view('welcome', compact('transaccion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaccion $transaccion): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaccion $transaccion): RedirectResponse
    {
        return redirect()->back();
    }
}
