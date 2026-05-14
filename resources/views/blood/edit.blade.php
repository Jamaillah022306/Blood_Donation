<x-app-layout>
<x-slot name="header"><h2>Edit Blood Donation</h2></x-slot>
<div class="py-6 max-w-xl mx-auto px-4">
  <form method="POST" action="{{ route('blood.update', $blood->id) }}">
    @csrf @method('PUT')
    <div class="mb-4">
      <label>Donor Name</label>
      <input type="text" name="donor_name" value="{{ $blood->donor_name }}"
             class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
      <label>Blood Type</label>
      <select name="blood_type" class="w-full border p-2 rounded">
        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
          <option {{ $blood->blood_type == $bt ? 'selected' : '' }}>{{ $bt }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-4">
      <label>Number of Bags</label>
      <input type="number" name="bags" value="{{ $blood->bags }}"
             class="w-full border p-2 rounded" min="1" required>
    </div>
    <div class="mb-4">
      <label>Status</label>
      <select name="status" class="w-full border p-2 rounded">
        @foreach(['available','used','expired'] as $s)
          <option value="{{ $s }}" {{ $blood->status == $s ? 'selected' : '' }}>
            {{ ucfirst($s) }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-4">
      <label>Donation Date</label>
      <input type="date" name="donation_date" value="{{ $blood->donation_date }}"
             class="w-full border p-2 rounded" required>
    </div>
    <button class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
    <a href="{{ route('blood.index') }}" class="ml-4 text-gray-600">Cancel</a>
  </form>
</div>
</x-app-layout>
