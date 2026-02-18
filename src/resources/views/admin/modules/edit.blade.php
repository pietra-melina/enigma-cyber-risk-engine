<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Edit Module</h2></x-slot>
  <div class="p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('modules.update', $module) }}" class="space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block">Title</label>
        <input name="title" class="w-full border rounded p-2" value="{{ $module->title }}" required>
      </div>
      <div>
        <label class="block">Description</label>
        <textarea name="description" class="w-full border rounded p-2">{{ $module->description }}</textarea>
      </div>
      <div>
        <label><input type="checkbox" name="is_active" value="1" @if($module->is_active) checked @endif> Active</label>
      </div>
      <button class="px-4 py-2 bg-black text-white rounded">Update</button>
    </form>
  </div>
</x-app-layout>
