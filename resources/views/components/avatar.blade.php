{{-- Foto profil user, atau inisial nama kalau belum upload foto. Pakai: <x-avatar :user="$user" :size="40" /> --}}
@props(['user', 'size' => 40])

@php($fontSize = max(11, (int) round($size * 0.38)))

<span {{ $attributes->merge(['class' => 'avatar '.tone($user->id)]) }}
      style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ $fontSize }}px;" aria-hidden="true">
    @if ($user->avatar_url)
        <img src="{{ $user->avatar_url }}" alt="">
    @else
        {{ $user->initials }}
    @endif
</span>
