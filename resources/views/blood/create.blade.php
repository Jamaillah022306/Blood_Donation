<x-app-layout>
<x-slot name="header"><h2>Add Blood Donation</h2></x-slot>
<div class="py-6 max-w-xl mx-auto px-4">
  <form method="POST" action="{{ route('blood.store') }}">
    @csrf
    <div class="mb-4">
      <label>Donor Name</label>
      <input type="text" name="donor_name" class="w-full border p-2 rounded" required>
    </div>
    <div class="mb-4">
      <label>Blood Type</label>
      <select name="blood_type" class="w-full border p-2 rounded">
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
      </select>
    </div>
    <div class="mb-4">
      <label>Number of Bags</label>
      <input type="number" name="bags" class="w-full border p-2 rounded" min="1" required>
    </div>
    <div class="mb-4">
      <label>Status</label>
      <select name="status" class="w-full border p-2 rounded">
        <option value="available">Available</option>
        <option value="used">Used</option>
        <option value="expired">Expired</option>
      </select>
    </div>
    <div class="mb-4">
      <label>Donation Date</label>
      <input type="date" name="donation_date" class="w-full border p-2 rounded" required>
    </div>
    <button class="bg-red-600 text-white px-6 py-2 rounded">Save</button>
    <a href="{{ route('blood.index') }}" class="ml-4 text-gray-600">Cancel</a>
  </form>
</div>
</x-app-layout>
