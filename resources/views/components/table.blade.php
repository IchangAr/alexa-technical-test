<div class="overflow-x-auto rounded-lg border border-slate-200">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-slate-200 text-sm text-left']) }}>
        {{ $slot }}
    </table>
</div>
