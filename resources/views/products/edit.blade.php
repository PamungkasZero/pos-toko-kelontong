@extends('layouts.app')

@section('title', 'Edit Barang - Toko Kelontong Mandiri')

@section('content')
<div class="w-full max-w-xl mx-auto px-6 py-6 space-y-4">
    <!-- Tautan Kembali -->
    <a href="{{ route('products.index') }}"
       class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Kembali ke Daftar Barang</span>
    </a>

    <!-- Kartu Form Edit Barang -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-2xs p-5 md:p-6">
        <div class="mb-5 pb-3 border-b border-slate-100">
            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Edit Barang: {{ $product->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui data atau stok barang dalam katalog toko.</p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
</div>
@endsection
