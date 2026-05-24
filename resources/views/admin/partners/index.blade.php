@extends('layouts.admin')

@section('title', 'Kelola Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Tambah, ubah, dan hapus partner dengan mudah.')

@section('content')
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-indigo-700">Data Partner</h1>
            <p class="text-slate-500 mt-2">Kelola partner yang tampil di halaman utama.</p>
        </div>
        <a href="{{ route('admin.partners.create') }}" class="inline-flex items-center justify-center rounded-3xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-lg hover:bg-indigo-700 transition">Tambah Partner</a>
    </div>

    <form action="{{ route('admin.partners.index') }}" method="GET" class="mb-6">
        <div class="max-w-md">
            <label for="search" class="sr-only">Cari Partner</label>
            <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Cari partner berdasarkan nama"
                class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10" />
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-xl overflow-hidden">
            <thead class="bg-indigo-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Logo</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Nama Partner</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-indigo-700 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partners as $partner)
                <tr class="border-b hover:bg-indigo-50 transition">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="w-20 h-20 object-contain rounded-xl border border-slate-100 bg-slate-50">
                    </td>
                    <td class="px-6 py-4 font-semibold">{{ $partner->name }}</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.partners.edit', $partner->id) }}" class="rounded-2xl border border-indigo-100 bg-indigo-50 px-4 py-2 text-xs font-bold text-indigo-600 hover:bg-indigo-100 transition">Edit</a>
                            <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus partner ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-2xl border border-rose-100 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-100 transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada data partner.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
