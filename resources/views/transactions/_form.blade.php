@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="type" class="form-label">Tipe transaksi</label>
        <select id="type" name="type" class="form-input" required>
            <option value="income" @selected(old('type', $transaction->type ?? 'income') === 'income')>Pemasukan</option>
            <option value="expense" @selected(old('type', $transaction->type ?? '') === 'expense')>Pengeluaran</option>
        </select>
    </div>

    <div>
        <label for="category" class="form-label">Kategori</label>
        <input id="category" name="category" type="text" class="form-input" value="{{ old('category', $transaction->category ?? '') }}" placeholder="Contoh: Penjualan, Bahan Baku" required>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="form-label">Deskripsi</label>
        <input id="description" name="description" type="text" class="form-input" value="{{ old('description', $transaction->description ?? '') }}" placeholder="Contoh: Penjualan kopi harian" required>
    </div>

    <div>
        <label for="amount" class="form-label">Nominal</label>
        <input id="amount" name="amount" type="number" min="1" step="0.01" class="form-input" value="{{ old('amount', isset($transaction) ? (float) $transaction->amount : '') }}" required>
    </div>

    <div>
        <label for="date" class="form-label">Tanggal</label>
        <input id="date" name="date" type="date" class="form-input" value="{{ old('date', isset($transaction) ? $transaction->date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>

    <div class="md:col-span-2">
        <label for="note" class="form-label">Catatan</label>
        <textarea id="note" name="note" rows="4" class="form-input" placeholder="Opsional">{{ old('note', $transaction->note ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button type="submit" class="btn-primary text-sm">{{ $submitLabel }}</button>
    <a href="{{ route('transactions.index') }}" class="btn-secondary text-center text-sm">Batal</a>
</div>
