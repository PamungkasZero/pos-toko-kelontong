@csrf

<div class="space-y-5">
    <!-- Kode Barang -->
    <div>
        <label for="code" class="block text-sm font-medium text-gray-700 mb-1.5">
            Kode Barang <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="code"
               id="code"
               value="{{ old('code', $product->code ?? '') }}"
               placeholder="Contoh: BRG-001"
               maxlength="32"
               required
               class="w-full h-11 px-3.5 rounded-xl border {{ $errors->has('code') ? 'border-red-300 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-orange-500 focus:ring-orange-100' }} text-sm focus:outline-none focus:ring-2 transition bg-white" />
        @error('code')
            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <!-- Nama Barang -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
            Nama Barang <span class="text-red-500">*</span>
        </label>
        <input type="text"
               name="name"
               id="name"
               value="{{ old('name', $product->name ?? '') }}"
               placeholder="Contoh: Beras Pandan Wangi 5kg"
               maxlength="150"
               required
               class="w-full h-11 px-3.5 rounded-xl border {{ $errors->has('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-orange-500 focus:ring-orange-100' }} text-sm focus:outline-none focus:ring-2 transition bg-white" />
        @error('name')
            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                <span>{{ $message }}</span>
            </p>
        @enderror
    </div>

    <!-- Harga & Stok Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Harga (Rp) -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">
                Harga (Rp) <span class="text-red-500">*</span>
            </label>
            <input type="number"
                   name="price"
                   id="price"
                   value="{{ old('price', $product->price ?? '') }}"
                   placeholder="0"
                   min="0"
                   step="1"
                   required
                   class="w-full h-11 px-3.5 rounded-xl border tabular-nums {{ $errors->has('price') ? 'border-red-300 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-orange-500 focus:ring-orange-100' }} text-sm focus:outline-none focus:ring-2 transition bg-white" />
            @error('price')
                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Stok -->
        <div>
            <label for="stock" class="block text-sm font-medium text-gray-700 mb-1.5">
                Stok <span class="text-red-500">*</span>
            </label>
            <input type="number"
                   name="stock"
                   id="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   placeholder="0"
                   min="0"
                   step="1"
                   required
                   class="w-full h-11 px-3.5 rounded-xl border tabular-nums {{ $errors->has('stock') ? 'border-red-300 focus:border-red-500 focus:ring-red-200' : 'border-gray-200 focus:border-orange-500 focus:ring-orange-100' }} text-sm focus:outline-none focus:ring-2 transition bg-white" />
            @error('stock')
                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>
    </div>
</div>

<!-- Tombol Aksi -->
<div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
    <a href="{{ route('products.index') }}"
       class="min-h-[44px] px-5 rounded-xl border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50 transition flex items-center justify-center">
        Batal
    </a>
    <button type="submit"
            class="min-h-[44px] px-6 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold transition shadow-sm flex items-center justify-center">
        Simpan
    </button>
</div>
