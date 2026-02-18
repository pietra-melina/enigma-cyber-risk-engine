<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard</h2>
    </x-slot>

    <div class="p-6 max-w-6xl mx-auto space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-gray-100">{{ session('status') }}</div>
        @endif
        @if (session('evidence_id'))
            <div class="p-3 rounded bg-green-50 border border-green-200 text-sm">
                <div><strong>Evidence ID:</strong> {{ session('evidence_id') }}</div>
                <div><strong>SHA-256:</strong> <code>{{ session('sha256') }}</code></div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Total payloads</div>
                <div class="text-2xl font-bold">{{ $stats['total_payloads'] }}</div>
            </div>
            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Average risk (24h)</div>
                <div class="text-2xl font-bold">{{ $stats['avg_risk_24h'] }}</div>
            </div>
            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Attempts (24h)</div>
                <div class="text-2xl font-bold">{{ $stats['attempts_24h'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Latest Risk Events</h3>
                <ul class="space-y-2 text-sm">
                    @forelse($recentRiskEvents as $event)
                        <li class="border-b pb-2">
                            <div class="flex justify-between">
                                <span class="font-medium">{{ $event->risk_score }} ({{ $event->risk_level ?? 'n/a' }})</span>
                                <span class="text-gray-500">{{ $event->created_at }}</span>
                            </div>
                            <div class="text-gray-600">{{ $event->reason }}</div>
                        </li>
                    @empty
                        <li class="text-gray-500">No risk events yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-3">Latest Payload Submissions</h3>
                <ul class="space-y-2 text-sm">
                    @forelse($recentPayloads as $payload)
                        <li class="border-b pb-2 flex justify-between">
                            <div>
                                <div class="font-medium">
                                    <a class="underline" href="{{ route('payloads.show', $payload->evidence_id) }}">{{ $payload->evidence_id }}</a>
                                </div>
                                <div class="text-gray-500">{{ $payload->created_at }}</div>
                            </div>
                            <div class="text-green-700">encrypted</div>
                        </li>
                    @empty
                        <li class="text-gray-500">No payload submissions yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="bg-white shadow rounded p-4">
            <h3 class="font-semibold mb-3">Top 5 users by risk (24h)</h3>
            <ul class="space-y-2 text-sm">
                @forelse($topRiskUsers as $entry)
                    <li class="border-b pb-2 flex justify-between">
                        <span>{{ $entry->name }}</span>
                        <span class="font-medium">{{ number_format($entry->avg_risk, 2) }}</span>
                    </li>
                @empty
                    <li class="text-gray-500">No risk data in the last 24 hours.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
