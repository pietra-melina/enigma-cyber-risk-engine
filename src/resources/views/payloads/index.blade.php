<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Payload Submissions</h2></x-slot>

  <div class="p-6 max-w-5xl mx-auto space-y-4">
    <a href="{{ route('payloads.create') }}" class="px-4 py-2 bg-black text-white rounded inline-block">Encrypt New Payload</a>

    <div class="bg-white shadow rounded p-4">
      <ul class="space-y-3 text-sm">
        @forelse($payloads as $payload)
          <li class="flex justify-between border-b pb-2">
            <div>
              <div class="font-semibold">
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
      <div class="mt-4">{{ $payloads->links() }}</div>
    </div>
  </div>
</x-app-layout>
