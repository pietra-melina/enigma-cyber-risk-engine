<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Modules</h2></x-slot>

  <div class="p-6 max-w-5xl mx-auto space-y-4">
    @if(session('status')) <div class="p-3 bg-gray-100 rounded">{{ session('status') }}</div> @endif

    <a href="{{ route('modules.create') }}" class="px-4 py-2 bg-black text-white rounded inline-block">New Module</a>

    <div class="bg-white shadow rounded p-4">
      <table class="w-full">
        <thead><tr class="text-left"><th>Title</th><th>Active</th><th></th></tr></thead>
        <tbody>
        @foreach($modules as $m)
          <tr class="border-t">
            <td class="py-2">{{ $m->title }}</td>
            <td class="py-2">{{ $m->is_active ? 'Yes' : 'No' }}</td>
            <td class="py-2 text-right">
              <a class="underline" href="{{ route('modules.edit', $m) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('modules.destroy', $m) }}">
                @csrf @method('DELETE')
                <button class="underline ml-3" onclick="return confirm('Delete?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      <div class="mt-4">{{ $modules->links() }}</div>
    </div>
  </div>
</x-app-layout>
