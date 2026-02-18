<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Case Studies</h2></x-slot>

  <div class="p-6 max-w-6xl mx-auto space-y-4">
    @if(session('status')) <div class="p-3 bg-gray-100 rounded">{{ session('status') }}</div> @endif

    <a href="{{ route('cases.create') }}" class="px-4 py-2 bg-black text-white rounded inline-block">New Case</a>

    <div class="bg-white shadow rounded p-4">
      <table class="w-full">
        <thead><tr class="text-left">
          <th>Title</th><th>Module</th><th>Type</th><th>Score</th><th></th>
        </tr></thead>
        <tbody>
        @foreach($cases as $c)
          <tr class="border-t">
            <td class="py-2">{{ $c->title }}</td>
            <td class="py-2">{{ $c->module?->title }}</td>
            <td class="py-2">{{ $c->answer_type }}</td>
            <td class="py-2">{{ $c->max_score }}</td>
            <td class="py-2 text-right">
              <a class="underline" href="{{ route('cases.edit', $c) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('cases.destroy', $c) }}">
                @csrf @method('DELETE')
                <button class="underline ml-3" onclick="return confirm('Delete?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      <div class="mt-4">{{ $cases->links() }}</div>
    </div>
  </div>
</x-app-layout>
