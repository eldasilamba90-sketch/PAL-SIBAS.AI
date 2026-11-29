@if(session('success'))
    <x-alert type="success" :message="session('success')" class="mb-5" />
@endif

@if(session('error'))
    <x-alert type="error" :message="session('error')" class="mb-5" />
@endif

@if(session('warning'))
    <x-alert type="warning" :message="session('warning')" class="mb-5" />
@endif

@if(session('info'))
    <x-alert type="info" :message="session('info')" class="mb-5" />
@endif

@if(session('status'))
    <x-alert type="info" :message="session('status')" class="mb-5" />
@endif

@if(isset($errors) && $errors->any())
    <x-alert type="error" title="Periksa Kembali Input Form Anda" class="mb-5">
        <ul class="space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

