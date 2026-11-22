@extends('layouts.app')

@section('title', 'Edit Barang - Toko Kelontong Mandiri')

@section('content')
<div class="max-w-xl mx-auto">
    <!-- Tautan Kembali -->
    <a href="{{ route('products.index') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900 transition mb-6">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Kembali ke Daftar Barang</span>
    </a>

    <!-- Kartu Form Edit Barang -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-gray-900">Edit Barang</h1>
            <p class="text-xs text-gray-500 mt-1">Perbarui data atau stok untuk barang <strong>{{ $product->name }}</strong>.</p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
</div>
@endsection
