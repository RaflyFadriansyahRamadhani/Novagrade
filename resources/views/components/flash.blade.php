@if(session('success'))
    <div class="alert alert-success mb-5" role="status">
        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error mb-5" role="alert">
        <x-icon name="exclamation" class="mt-0.5 h-4 w-4 shrink-0" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error mb-5" role="alert">
        <x-icon name="exclamation" class="mt-0.5 h-4 w-4 shrink-0" />
        <ul class="space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
