@csrf

<div class="space-y-4" x-data="{ priceVal: '{{ old('price', $product->price ?? '') }}' }">
    <!-- Kode Barang -->
    <div>
        <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
            Kode Barang / SKU <span class="text-[#D71920]">*</span>
        </label>
        <input type="text"
               name="code"
               id="code"
               value="{{ old('code', $product->code ?? '') }}"
               placeholder="Contoh: BRG-001"
               maxlength="32"
               required
               class="w-full h-10 px-3 rounded-md border {{ $errors->has('code') ? 'border-rose-300 focus:border-rose-500' : 'border-slate-300 focus:border-[#0052A5]' }} text-xs font-medium focus:outline-none transition bg-white text-slate-800 font-mono shadow-2xs" />
        @error('code')
            <p class="mt-1 text-xs text-[#D71920] font-semibold">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Nama Barang -->
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
            Nama Barang <span class="text-[#D71920]">*</span>
        </label>
        <input type="text"
               name="name"
               id="name"
               value="{{ old('name', $product->name ?? '') }}"
               placeholder="Contoh: Beras Pandan Wangi 5kg"
               maxlength="150"
               required
               class="w-full h-10 px-3 rounded-md border {{ $errors->has('name') ? 'border-rose-300 focus:border-rose-500' : 'border-slate-300 focus:border-[#0052A5]' }} text-xs font-medium focus:outline-none transition bg-white text-slate-800 shadow-2xs" />
        @error('name')
            <p class="mt-1 text-xs text-[#D71920] font-semibold">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- Harga & Stok Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <!-- Harga (Rp) -->
        <div>
            <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                Harga Satuan (Rp) <span class="text-[#D71920]">*</span>
            </label>
            <input type="number"
                   name="price"
                   id="price"
                   x-model="priceVal"
                   placeholder="0"
                   min="0"
                   step="1"
                   required
                   class="w-full h-10 px-3 rounded-md border tabular-nums {{ $errors->has('price') ? 'border-rose-300 focus:border-rose-500' : 'border-slate-300 focus:border-[#0052A5]' }} text-xs font-bold focus:outline-none transition bg-white text-slate-800 shadow-2xs" />
            <div x-show="priceVal > 0" class="mt-1 text-[11px] text-slate-500 font-medium">
                Pratinjau: <span class="font-bold text-slate-900" x-text="'Rp ' + Number(priceVal || 0).toLocaleString('id-ID')"></span>
            </div>
            @error('price')
                <p class="mt-1 text-xs text-[#D71920] font-semibold">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Stok -->
        <div>
            <label for="stock" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1">
                Stok Awal (Unit) <span class="text-[#D71920]">*</span>
            </label>
            <input type="number"
                   name="stock"
                   id="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   placeholder="0"
                   min="0"
                   step="1"
                   required
                   class="w-full h-10 px-3 rounded-md border tabular-nums {{ $errors->has('stock') ? 'border-rose-300 focus:border-rose-500' : 'border-slate-300 focus:border-[#0052A5]' }} text-xs font-bold focus:outline-none transition bg-white text-slate-800 shadow-2xs" />
            @error('stock')
                <p class="mt-1 text-xs text-[#D71920] font-semibold">
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
</div>

<!-- Tombol Aksi -->
<div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-end gap-2.5">
    <a href="{{ route('products.index') }}"
       class="h-9 px-4 rounded-md border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-all duration-100 active:scale-95 flex items-center justify-center">
        Batal
    </a>
    <button type="submit"
            class="h-9 px-5 rounded-md bg-[#0052A5] hover:bg-[#003d7a] text-white text-xs font-bold transition-all duration-100 active:scale-95 shadow-xs flex items-center justify-center">
        Simpan Barang
    </button>
</div>
