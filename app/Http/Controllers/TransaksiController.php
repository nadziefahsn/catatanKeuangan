<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Requests\TransaksiStoreRequest;
use App\Http\Requests\TransaksiUpdateRequest;
use Carbon\Carbon;


class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::latest()->paginate(5);
        $tgl_transaksi=Carbon::now()->timezone('Asia/Jakarta');
        $kategori=Kategori::pluck('kategori','id_kategori');
        return view('transaksis.index', compact('transaksis', 'tgl_transaksi', 'kategori'))
        ->with('',(request()->input('page',1) - 2) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tgl_transaksi=Carbon::now()->timezone('Asia/Jakarta');
        $kategori=Kategori::pluck('kategori','id_kategori');

        return view('transaksis.create', compact('tgl_transaksi', 'kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransaksiStoreRequest $request)
    {
        Transaksi::create($request->validated());
        $tgl_transaksi=Carbon::now()->timezone('Asia/Jakarta');
        return redirect()->route('transaksis.index')
        ->with('success', 'Transaksi created succesfuly');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        $tgl_transaksi=Carbon::now()->timezone('Asia/Jakarta');
        $kategori=Kategori::pluck('kategori','id_kategori');

        return view('transaksis.edit', compact('tgl_transaksi', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TransaksiUpdateRequest $request, Transaksi $transaksi)
    {
        $trasaksi->update($request->validated());

        return redirect()->route('transaksis.index')
        ->with('success', 'Transaksi updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')
        ->with('success', 'Transaksi deleted successsfuly');
    }
}
