{{--
    Avatar group — shows stacked avatars with overflow count.
    Usage:
    <x-ui.avatar-group :users="$teachers" max="4" size="sm" />
--}}
@props([
    'users' => [],   // array of ['name' => '...', 'avatar' => '...'] or just strings (names)
    'max'   => 4,
    'size'  => 'sm',  // xs, sm, md
])

@php
    $visible  = array_slice($users, 0, $max);
    $overflow = max(0, count($users) - $max);
@endphp

<div {{ $attributes->merge(['class' => 'flex -space-x-2']) }}>
    @foreach($visible as $user)
        @php
            $name   = is_array($user) ? ($user['name'] ?? '') : $user;
            $avatar = is_array($user) ? ($user['avatar'] ?? null) : null;
        @endphp
        <x-ui.avatar :name="$name" :src="$avatar" :size="$size" :ring="true" />
    @endforeach

    @if($overflow > 0)
        <div class="inline-flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-[10px] font-bold ring-2 ring-white dark:ring-gray-900
            {{ $size === 'xs' ? 'w-5 h-5' : ($size === 'md' ? 'w-8 h-8' : 'w-6 h-6') }}">
            +{{ $overflow }}
        </div>
    @endif
</div>
