<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Payload Evidence</h2></x-slot>

  <div class="p-6 max-w-3xl mx-auto">
    <div class="bg-white shadow rounded p-4 space-y-3 text-sm">
      <div><strong>Evidence ID:</strong> {{ $payload->evidence_id }}</div>
      <div><strong>SHA-256:</strong> <code>{{ $payload->sha256 }}</code></div>
      <div><strong>Created at:</strong> {{ $payload->created_at }}</div>
      <div><strong>Status:</strong> encrypted</div>
    </div>
  </div>
</x-app-layout>
