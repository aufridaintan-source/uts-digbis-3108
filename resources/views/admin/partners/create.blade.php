@extends('layouts.admin')

@section('title', 'Tambah Partner - Admin')
@section('page_title', 'Tambah Partner')
@section('page_subtitle', 'Tambahkan partner baru yang akan tampil di halaman utama.')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-3xl border border-slate-100 shadow-sm p-10 mt-12">
    <form action="{{ route('admin.partners.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Partner</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
            @error('name')<p class="text-rose-600 text-sm mt-2">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Logo URL</label>
            <input type="text" name="logo_url" value="{{ old('logo_url') }}" required placeholder="https://placehold.co/200x200" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
            @error('logo_url')<p class="text-rose-600 text-sm mt-2">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap gap-3 justify-between items-center">
            <a href="{{ route('admin.partners.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100 transition">Kembali</a>
            <button type="submit" class="rounded-3xl bg-indigo-600 px-8 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition">Simpan Partner</button>
        </div>
    </form>
</div>
@endsection
