<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">New Case Study</h2></x-slot>
  <div class="p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('cases.store') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block">Module</label>
        <select name="module_id" class="w-full border rounded p-2" required>
          @foreach($modules as $m)
            <option value="{{ $m->id }}">{{ $m->title }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block">Title</label>
        <input name="title" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Scenario</label>
        <textarea name="scenario" class="w-full border rounded p-2" required></textarea>
      </div>
      <div>
        <label class="block">Answer Type</label>
        <select name="answer_type" class="w-full border rounded p-2" required>
          <option value="exact">Exact</option>
          <option value="regex">Regex</option>
          <option value="hash">Hash</option>
        </select>
      </div>
      <div>
        <label class="block">Expected Answer</label>
        <input name="expected_answer" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block">Max Score</label>
        <input name="max_score" type="number" class="w-full border rounded p-2" required min="1" max="1000">
      </div>
      <button class="px-4 py-2 bg-black text-white rounded">Save</button>
    </form>
  </div>
</x-app-layout>
