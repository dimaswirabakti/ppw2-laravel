@if ($errors->any())
    <div role="alert" class="rounded-md border border-danger/30 bg-danger-soft p-4 text-sm text-danger">
        <p class="font-medium">Ada isian yang perlu diperbaiki:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
