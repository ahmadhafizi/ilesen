@php
    $multiple = $multiple ?? false;
    $max      = $max ?? ($multiple ? 10 : 1);
@endphp
<div class="doc-upload" data-max="{{ $max }}" data-required="{{ !empty($required) ? 1 : 0 }}" data-required-message="{{ $requiredMessage ?? 'Sila muat naik dokumen.' }}">
    <input type="file" class="doc-upload-input" name="{{ $name }}{{ $multiple ? '[]' : '' }}" {{ $multiple ? 'multiple' : '' }} hidden>
    <input type="file" class="doc-upload-picker" accept="image/jpeg,image/png,application/pdf,.jpg,.jpeg,.png,.pdf" {{ $multiple ? 'multiple' : '' }} hidden>
    <input type="file" class="doc-upload-camera" accept="image/*" capture="environment" hidden>
    <div class="doc-upload-zone">
        <i class="fa-solid fa-cloud-arrow-up doc-upload-icon"></i>
        <div class="doc-upload-title d-none d-md-block">Seret fail ke sini, atau</div>
        <div class="doc-upload-buttons">
            <button type="button" class="btn btn-primary doc-upload-take d-md-none"><i class="fa-solid fa-camera me-1"></i> Ambil Gambar</button>
            <button type="button" class="btn btn-outline-primary doc-upload-pick"><i class="fa-solid fa-folder-open me-1"></i> Pilih Fail</button>
        </div>
        <div class="doc-upload-hint">JPG, PNG atau PDF &middot; Maksimum 5MB setiap fail{{ $multiple ? ' · Sehingga ' . $max . ' fail' : '' }}</div>
    </div>
    <div class="doc-upload-list"></div>
</div>
