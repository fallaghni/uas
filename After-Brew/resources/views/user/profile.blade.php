@extends('layouts.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="admin-card p-4">
            <h4 class="fw-bold mb-3">Pembaruan Profil Pengguna</h4>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="address" class="form-control" rows="2" required>{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password baru">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi password baru">
                </div>

                <button type="submit" class="btn btn-coffee w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection