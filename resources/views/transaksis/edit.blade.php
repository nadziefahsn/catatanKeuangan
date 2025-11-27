@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit') }}</div>

                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('transaksis.index') }}"
                     class="btn btn-primary btn-sm">Back</a>
                </div>    
                    <form action="{{ route('transaksis.update',$transaksi->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="md-3">
                        <label for="inputTgl" class="form-label">Tanggal</label>
                        <input type="date" name="tgl_transaksi" class="form-control @error('tgl_transaksi') is-invalid
                        @enderror">
                        
                        <label for="inputKategori" class="form-label">Kategori</label>
                        <select name="kategori" id="inputKategori" class="form-control @error('kategori') is-invalid @enderror">
                        <option>-- kategori --</option>
                        @foreach ($kategori as $id_kategori =>$kategori)
                            <option value="{{ $kategori }}">{{ $kategori }}</option>
                        @endforeach
                         </select>

                        <label for="inputKeterangan" class="form-label">Keterangan</label>
                        <input name="keterangan" class="form-control @error('keterangan') is-invalid
                        @enderror" id="inputKeterangan" placeholder="Isi katerangan">

                        <label for="inputJenis" class="form-label">Jenis</label>
                        <select name="jenis_transaksi" id="inputJenis" class="form-control @error('jenis_transaksi') is-invalid @enderror">
                        <option>-- Jenis --</option>
                        <option value="status">-- Masuk --</option>
                        <option value="status">-- Keluar --</option>
                         </select>

                        <label for="inputNominal" class="form-label">Total</label>
                        <input type="number" name="nominal" class="form-control @error('nominal') is-invalid
                        @enderror" id="inputNominal" placeholder="Masukkan nominal"> 

                        </div>

                            @error('transaksi')
                            <div class="form-text"></div>
                            @enderror
                        </div>
                        <br>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
