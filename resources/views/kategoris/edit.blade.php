@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit') }}</div>

                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('kategoris.index') }}"
                     class="btn btn-primary btn-sm">Back</a>
                </div>    
                    <form action="{{ route('kategoris.update',$kategori->id_kategori) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="md-3">
                            <label for="inputKategori" class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid
                        @enderror" id="inputKategori" value="{{ $kategori->kategori }}"></input>
                            @error('kategori')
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
