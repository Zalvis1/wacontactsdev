@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border border-success focus:border-green-500 rounded-md shadow-sm', 'value' => 'iti__selected-dial-code']) }}>
