@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>
                <div class="card-body">

                    @session('success')
                        <div class="alert alert-success" role="alert">{{$value}}</div>
                    @endsession

                    {{-- first button --}}
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('transaksis.create') }}"
                            class="btn btn-outline-primary"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-database-add" viewBox="0 0 16 16">
                            <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0"/>
                            <path d="M12.096 6.223A5 5 0 0 0 13 5.698V7c0 .289-.213.654-.753 1.007a4.5 4.5 0 0 1 1.753.25V4c0-1.007-.875-1.755-1.904-2.223C11.022 1.289 9.573 1 8 1s-3.022.289-4.096.777C2.875 2.245 2 2.993 2 4v9c0 1.007.875 1.755 1.904 2.223C4.978 15.71 6.427 16 8 16c.536 0 1.058-.034 1.555-.097a4.5 4.5 0 0 1-.813-.927Q8.378 15 8 15c-1.464 0-2.766-.27-3.682-.687C3.356 13.875 3 13.373 3 13v-1.302c.271.202.58.378.904.525C4.978 12.71 6.427 13 8 13h.027a4.6 4.6 0 0 1 0-1H8c-1.464 0-2.766-.27-3.682-.687C3.356 10.875 3 10.373 3 10V8.698c.271.202.58.378.904.525C4.978 9.71 6.427 10 8 10q.393 0 .774-.024a4.5 4.5 0 0 1 1.102-1.132C9.298 8.944 8.666 9 8 9c-1.464 0-2.766-.27-3.682-.687C3.356 7.875 3 7.373 3 7V5.698c.271.202.58.378.904.525C4.978 6.711 6.427 7 8 7s3.022-.289 4.096-.777M3 4c0-.374.356-.875 1.318-1.313C5.234 2.271 6.536 2 8 2s2.766.27 3.682.687C12.644 3.125 13 3.627 13 4c0 .374-.356.875-1.318 1.313C10.766 5.729 9.464 6 8 6s-2.766-.27-3.682-.687C3.356 4.875 3 4.373 3 4"/>
                            </svg>
                        </a>
                    </div>
                    @section('modal')
                         <form action="{{ route('transaksis.store') }}" method="POST">
                    @csrf
                    <div class="md-2">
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
                            <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                        </form>
                        @endsection

                    {{-- Ini halaman create --}}
                    <!-- Modal -->
                    <div class="table-responsive">
                    <table class="table table-border table-striped mt-4">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Keterangan </th>
                                <th>Jenis</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Variablei untuk nomor --}}
                            @php
                                 $i=1;  
                            @endphp
                            @forelse ( $transaksis as $transaksi )
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$transaksi->tgl_transaksi}}</td>
                                    <td>{{$transaksi->kategori}}</td>
                                    <td>{{$transaksi->keterangan}}</td>
                                    <td>{{$transaksi->jenis_transaksi}}</td>              
                                    <td>{{$transaksi->nominal}}</td>                                   
                                    <td>
                                        <form action="{{ route('transaksis.destroy',$transaksi->id) }}" method="POST">
                                            <a href="{{ route('transaksis.edit',$transaksi->id) }}" class="btn btn-outline-primary btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                                </svg>
                                            </a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure want to delete this {{ $transaksi->transaksi}}');"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                            <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                                            </svg></button>
                                        </form>    
                                    </td>
                                </tr>
                            @empty
                                <td colspan="6">There are no data</td>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    <div class="d-flex justify-content-end">
                        {{ $transaksis->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

                           