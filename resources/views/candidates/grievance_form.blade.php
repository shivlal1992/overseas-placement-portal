@extends('layouts.role')

@section('content')
<div class="container mx-auto p-6">

  <div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-bold">Submit a Grievance</h2>

    <a href="{{ route('grievances.my') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-100 hover:bg-blue-200 text-blue-800 font-semibold">
      View My Grievances →
    </a>
  </div>

  <form method="POST" action="{{ route('grievance.submit') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-4">
      <label class="block font-medium mb-1">Subject</label>
      <input type="text" name="subject" class="form-input w-full border rounded p-2" required>
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Message</label>
      <textarea name="message" rows="5" class="form-textarea w-full border rounded p-2" required></textarea>
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Priority</label>
      <select name="priority" class="form-select w-full border rounded p-2">
        <option value="normal">Normal</option>
        <option value="high">High</option>
        <option value="urgent">Urgent</option>
        <option value="low">Low</option>
      </select>
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Attachment (optional)</label>
      <input type="file" name="attachments" class="form-input w-full">
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
      Submit Grievance
    </button>
  </form>
</div>
@endsection
