@php use Illuminate\Support\Carbon; @endphp
@props(['jiri'])

<a href="{{ route('jiri.show', $jiri) }}" {{ $attributes->class([
    'block bg-white rounded-xl p-5 hover:shadow-md',
    'border border-blue-800' => $jiri->status === 'ongoing',
]) }}>
    <div class="flex justify-between items-start gap-3 mb-2">
        <h3 class="font-semibold">{{ $jiri->name }}</h3>
        <x-jiri.status-badge :status="$jiri->status"/>
    </div>

    <p class="text-sm text-gray-500 mb-4">
        {{ Carbon::parse($jiri->date)->format('d/m/Y') }}
        · {{ substr($jiri->begins_at, 0, 5) }} – {{ substr($jiri->ends_at, 0, 5) }}
    </p>

    <div class="flex gap-4 text-sm text-gray-600">
        <span>{{ trans_choice('messages.students-count', $jiri->evaluated_count) }}</span>
        <span>{{ trans_choice('messages.members-count', $jiri->evaluators_count) }}</span>
    </div>
</a>
