<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">{{ $caseStudy->title }}</h2>
  </x-slot>

  <div class="p-6 max-w-3xl mx-auto space-y-4">
    <div class="bg-white shadow rounded p-4">
      <h3 class="font-semibold">Scenario</h3>
      <p class="mt-2 whitespace-pre-line">{{ $caseStudy->scenario }}</p>
    </div>

    @if (session('status'))
      <div class="p-3 rounded bg-gray-100">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('lab.submit', $caseStudy) }}" class="bg-white shadow rounded p-4 space-y-3">
      @csrf
      <label class="block font-semibold">Your answer</label>
      <textarea name="answer" class="w-full border rounded p-2" rows="5"></textarea>
      <button class="px-4 py-2 bg-black text-white rounded">Submit</button>
    </form>
  </div>
</x-app-layout>
