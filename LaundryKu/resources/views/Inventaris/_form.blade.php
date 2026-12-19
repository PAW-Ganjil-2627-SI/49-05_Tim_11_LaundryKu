@php
    $item = $inventaris ?? null;
    $semuaKolom = ! $item || auth()->user()->can('updateSemuaKolom', $item);
@endphp

@foreach([
    'nama_barang' => 'Nama Barang',
    'merek' => 'Merek Barang',
    'kapasitas' => 'Kapasitas Barang',
    'status_operasional' => 'Status Operasional / Kondisi',
] as $field => $label)
    <div class="mb-3">
        <label for="{{ $field }}" class="form-label lk-form-label">{{ $label }}</label>
        <input type="text" id="{{ $field }}" name="{{ $field }}"
               class="form-control lk-form-control @error($field) is-invalid @enderror"
               value="{{ old($field, $item->$field ?? '') }}" required
               @readonly(! $semuaKolom && $field !== 'status_operasional')>
        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
@endforeach

@if($item && ! $semuaKolom)
    <div class="alert alert-info small mb-0">Petugas hanya dapat mengubah status operasional barang.</div>
@endif