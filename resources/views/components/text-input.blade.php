@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 bg-gray-50 focus:bg-white focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm w-full transition duration-200 ease-in-out']) }}>