@if (session('success'))
    <div class="flash success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="flash error" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="flash error validation-summary" role="alert">
        <strong>Periksa kembali data yang diisi.</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
