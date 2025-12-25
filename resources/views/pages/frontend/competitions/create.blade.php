@extends('layouts.frontend.master')

@section('title', 'Perlombaan — GIDESA Desa Giriwangi')
@section('content')

<!--====== Page Title start ======-->
<section class="page-title-area">
    <div class="container">
        <h2 class="title">Perlombaan</h2>
        <ul class="breadcrumb-nav">
            <li><a href="{{url('/')}}">Beranda</a></li>
            <li class="active">Perlombaan</li>
        </ul>
    </div>
</section>
<!--====== Page Title End ======-->

<section class="my-5">
    <div class="container">
        <div class="card">
            <h3 class="card-header">🥇 • Daftar Perlombaan</h3>
            <div class="card-body">
                <form method="POST" action="{{route('competitions.store')}}" enctype="multipart/form-data"
                    class="needs-validation" novalidate="">
                    @csrf
                    <div class="card-body">
                        @if (\Session::has('success'))
                        <div class="alert alert-success">
                            <ul>
                                <li>{!! \Session::get('success') !!}</li>
                            </ul>
                        </div>
                        @endif
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="form-row">
                            {{-- nama lengkap input --}}
                            <div class="form-group col-md-12 mb-2">
                                <label for="nama_peserta">Nama peserta/Nama Ketua (Jika team) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <input required id="nama_peserta" type="text" value="{{ old('nama_peserta') }}"
                                        class="form-control" name="nama_peserta">
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            {{-- alamat input --}}
                            <div class="form-group col-md-6 mb-2">
                                <label for="nama_tim">Nama tim (Isi jika lomba nya team)</label>
                                <div class="input-group mb-3">
                                    <input required id="nama_tim" type="text" class="form-control"
                                        value="{{ old('nama_tim') }}" name="nama_tim">
                                </div>
                            </div>
                            {{-- nomor handphone input --}}
                            <div class="form-group col-md-6 mb-2">
                                <label for="nomor_handphone">Nomor handphone <span class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <input id="nomor_handphone" type="tel" value="{{ old('nomor_handphone') }}"
                                        class="form-control" name="nomor_handphone">
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            {{-- gender input --}}
                            <div class="form-group col-md-6 mb-2">
                                <label for="nama_sekolah">Nama sekolah <span class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <input required id="nama_sekolah" type="text" class="form-control"
                                        value="{{ old('nama_sekolah') }}" name="nama_sekolah">
                                </div>
                            </div>
                            {{-- angkatan input --}}
                            <div class="form-group col-md-6 mb-2">
                                <label for="nama_lomba">Pilih lomba <span class="text-danger">*</span></label>
                                <div class="input-group mb-3">
                                    <select required class="custom-select" name="nama_lomba" id="nama_lomba">
                                        @foreach($items as $item)
                                        <option value="{{ $item->nama_lomba }}">{{ $item->nama_lomba }} —
                                            ({{ $item->tipe_lomba }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- upload foto --}}
                        <label for="bukti_pembayaran">Bukti pembayaran <span class="text-danger">*</span></label>
                        <div class="input-group mb-3">
                            <div class="custom-file">
                                <input type="file" name="bukti_pembayaran" class="custom-file-input"
                                    id="bukti_pembayaran" aria-describedby="bukti_pembayaran">
                                <label class="custom-file-label" for="bukti_pembayaran">Upload bukti pembayaran</label>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-3" type="submit">Daftar</button>
                        <button class="btn btn-light" type="reset">Reset</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

@endsection
