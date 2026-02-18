<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Edit Case Study</h2></x-slot>
  <div class="p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('cases.update', $case) }}" class="space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block">Module</label>
        <select name="module_id" class="w-full border rounded p-2" required>
          @foreach($modules as $m)
            <option value="{{ $m->id }}" @if($case->module_id == $m->id) selected @endif>{{ $m->title }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block">Title</label>
        <input name="title" class="w-full border rounded p-2" value="{{ $case->title }}" required>
      </div>
      <div>
        <label class="block">Scenario</label>
        <textarea name="scenario" class="w-full border rounded p-2" required>{{ $case->scenario }}</textarea>
      </div>
      <div>
        <label class="block">Answer Type</label>
        <select name="answer_type" class="w-full border rounded p-2" required>
          <option value="exact" @if($case->answer_type=='exact') selected @endif>Exact</option>
          <option value="regex" @if($case->answer_type=='regex') selected @endif>Regex</option>
          <option value="hash" @if($case->answer_type=='hash') selected @endif>Hash</option>
        </select>
      </div>
      <div>
        <label class="block">Expected Answer</label>
        <input name="expected_answer" class="w-full border rounded p-2" value="{{ $case->expected_answer }}" required>
      </div>
      <div>
        <label class="block">Max Score</label>
        <input name="max_score" type="number" class="w-full border rounded p-2" value="{{ $case->max_score }}" required min="1" max="1000">
      </div>
      <button class="px-4 py-2 bg-black text-white rounded">Update</button>
    </form>
  </div>
</x-app-layout>
