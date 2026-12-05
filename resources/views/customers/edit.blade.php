@extends('layouts.app')
@section('title', 'Edit Pelanggan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Edit Data Pelanggan</div>
            <div class="card-body">
                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon *</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat *</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection