<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Enigma: Encrypt Payload</h2></x-slot>

  <div class="p-6 max-w-3xl mx-auto space-y-4">
    <div class="bg-white shadow rounded p-4 text-sm text-gray-700">
      Submit plaintext payload. The system encrypts it at rest, stores only ciphertext, and generates evidence metadata + risk prediction.
    </div>

    <form method="POST" action="{{ route('payloads.store') }}" class="bg-white shadow rounded p-4 space-y-3">
      @csrf
      <label class="block font-semibold" for="payload">Payload</label>
      <textarea id="payload" name="payload" rows="10" class="w-full border rounded p-2" required>{{ old('payload') }}</textarea>
      @error('payload')
        <div class="text-red-600 text-sm">{{ $message }}</div>
      @enderror
      <button class="px-4 py-2 bg-black text-white rounded">Encrypt + Predict Risk</button>
    </form>
  </div>
</x-app-layout>
