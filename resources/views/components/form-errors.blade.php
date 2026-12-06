@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'alert-error']) }}>
        <p class="font-semibold">Periksa kembali data berikut:</p>
        <ul class="mt-1 list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
