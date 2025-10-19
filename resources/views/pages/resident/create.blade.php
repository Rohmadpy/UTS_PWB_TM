@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Penduduk</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/resident" method="POST">
                @csrf
                @method('POST')
                <div class="card">
                    <div class="card-body">
                        {{-- NIK --}}
                        <div class="form-group mb-3">
                            <label for="nik">NIK</label>
                            <input type="number" inputmode="numeric" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik') }}">
                            @error('nik')
                                <div class="invalid-feedback">
                                    NIK wajib diisi dan harus berupa angka unik.
                                </div>
                            @enderror
                        </div>

                        {{-- Nama Lengkap --}}
                        <div class="form-group mb-3">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                            @error('name')
                                <div class="invalid-feedback">
                                    Nama lengkap wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="form-group mb-3">
                            <label>Jenis Kelamin</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" id="gender_male" name="gender" value="male" {{ old('gender') == 'male' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_male">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" id="gender_female" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_female">Perempuan</label>
                            </div>
                            @error('gender')
                                <div class="text-danger small mt-1">Pilih salah satu jenis kelamin.</div>
                            @enderror
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="form-group mb-3">
                            <label for="birth_date">Tanggal Lahir</label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                            @error('birth_date')
                                <div class="invalid-feedback">
                                    Tanggal lahir wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Tempat Lahir --}}
                        <div class="form-group mb-3">
                            <label for="birth_place">Tempat Lahir</label>
                            <input type="text" class="form-control @error('birth_place') is-invalid @enderror" id="birth_place" name="birth_place" value="{{ old('birth_place') }}">
                            @error('birth_place')
                                <div class="invalid-feedback">
                                    Tempat lahir wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="form-group mb-3">
                            <label for="address">Alamat</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" cols="30" rows="3">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">
                                    Alamat wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Agama --}}
                        <div class="form-group mb-3">
                            <label for="religion">Agama</label>
                            <input type="text" class="form-control @error('religion') is-invalid @enderror" id="religion" name="religion" value="{{ old('religion') }}">
                            @error('religion')
                                <div class="invalid-feedback">
                                    Agama wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Status Perkawinan --}}
                        <div class="form-group mb-3">
                            <label for="marital_status">Status Perkawinan</label>
                            <select name="marital_status" id="marital_status" class="form-control @error('marital_status') is-invalid @enderror">
                                <option value="">-- Pilih Status --</option>
                                <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Belum menikah</option>
                                <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Sudah menikah</option>
                                <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>Cerai</option>
                                <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Janda/Duda</option>
                            </select>
                            @error('marital_status')
                                <div class="invalid-feedback">
                                    Pilih status perkawinan.
                                </div>
                            @enderror
                        </div>

                        {{-- Pekerjaan --}}
                        <div class="form-group mb-3">
                            <label for="occupation">Pekerjaan</label>
                            <input type="text" name="occupation" id="occupation" class="form-control @error('occupation') is-invalid @enderror" value="{{ old('occupation') }}">
                            @error('occupation')
                                <div class="invalid-feedback">
                                    Pekerjaan wajib diisi.
                                </div>
                            @enderror
                        </div>

                        {{-- Telepon --}}
                        <div class="form-group mb-3">
                            <label for="phone">Telepon</label>
                            <input type="text" inputmode="numeric" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">
                                    Nomor telepon wajib diisi dan hanya boleh angka.
                                </div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="form-group mb-3">
                            <label>Status</label><br>
                            <div class="form-check">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status_active" value="active" {{ old('status') == 'active' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_active">Aktif</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status_moved" value="moved" {{ old('status') == 'moved' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_moved">Pindah</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status_deceased" value="deceased" {{ old('status') == 'deceased' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_deceased">Almarhum</label>
                            </div>
                            @error('status')
                                <div class="text-danger small mt-1">Pilih status penduduk.</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px;">
                            <a href="/resident" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
