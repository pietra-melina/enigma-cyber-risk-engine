<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Enigmas / Crypto Lab</h2></x-slot>

  <div class="p-6 max-w-5xl mx-auto space-y-4">
    <div class="bg-white shadow rounded p-4">
      <p class="text-gray-600">
        Aqui você resolve <b>enigmas de encriptação/cripto</b>. Cada submissão gera auditoria e alimenta o motor de <b>previsão de risco</b>.
      </p>
    </div>

    <div class="bg-white shadow rounded p-4">
      <ul class="space-y-3">
        @foreach($cases as $c)
          <li class="flex justify-between border-b pb-2">
            <div>
              <div class="font-semibold">{{ $c->title }}</div>
              <div class="text-sm text-gray-500">{{ $c->module?->title }} • {{ $c->answer_type }}</div>
            </div>
            <a class="underline" href="{{ route('lab.show', $c) }}">Open</a>
          </li>
        @endforeach
      </ul>
      <div class="mt-4">{{ $cases->links() }}</div>
    </div>
  </div>
</x-app-layout>
