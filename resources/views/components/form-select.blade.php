@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-md border-gray-300 shadow-sm focus:border-sky-600 focus:ring-sky-600']) }}>
    {{ $slot }}
</select>
