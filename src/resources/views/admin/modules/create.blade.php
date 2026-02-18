<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">New Module</h2></x-slot>
  <div class="p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('modules.store') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block">Title</label>
        <input name="title" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Description</label>
        <textarea name="description" class="w-full border rounded p-2"></textarea>
      </div>
      <div>
        <label><input type="checkbox" name="is_active" value="1"> Active</label>
      </div>
      <button class="px-4 py-2 bg-black text-white rounded">Save</button>
    </form>
  </div>
</x-app-layout>
