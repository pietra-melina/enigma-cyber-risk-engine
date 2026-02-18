<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Enigma: {{ $caseStudy->title }}</h2></x-slot>
  <div class="p-6 max-w-2xl mx-auto space-y-4">
    <div class="bg-white shadow rounded p-4">
      <div class="mb-2 text-gray-700">{{ $caseStudy->scenario }}</div>
      <div class="text-xs text-gray-500">Tipo: {{ $caseStudy->answer_type }} | Pontuação máxima: {{ $caseStudy->max_score }}</div>
    </div>
    <form method="POST" action="{{ route('lab.submit', $caseStudy) }}" class="space-y-4">
      @csrf
      <div>
        <label class="block">Sua resposta</label>
        <input name="answer" class="w-full border rounded p-2" required>
      </div>
      <button class="px-4 py-2 bg-black text-white rounded">Enviar</button>
    </form>
  </div>
</x-app-layout>
