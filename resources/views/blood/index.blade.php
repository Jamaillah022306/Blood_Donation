<x-app-layout>
<x-slot name="header">
    <h2>Manage Blood Donations</h2>
</x-slot>
<div class="py-6 max-w-7xl mx-auto px-4">
  @if(session('success'))
    <div class="bg-green-100 p-3 rounded mb-4">{{ session('success') }}</div>
  @endif
  <a href="{{ route('blood.create') }}"
     class="bg-red-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Add Donation
  </a>
  <table class="w-full border-collapse border border-gray-300 mt-4">
    <thead class="bg-red-700 text-white">
      <tr>
        <th class="p-2 border">Donor Name</th>
        <th class="p-2 border">Blood Type</th>
        <th class="p-2 border">Bags</th>
        <th class="p-2 border">Status</th>
        <th class="p-2 border">Date</th>
        <th class="p-2 border">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($donations as $d)
      <tr class="hover:bg-gray-50">
        <td class="p-2 border">{{ $d->donor_name }}</td>
        <td class="p-2 border text-center font-bold text-red-700">{{ $d->blood_type }}</td>
        <td class="p-2 border text-center">{{ $d->bags }}</td>
        <td class="p-2 border text-center">{{ $d->status }}</td>
        <td class="p-2 border">{{ $d->donation_date }}</td>
        <td class="p-2 border text-center">
          <a href="{{ route('blood.edit', $d->id) }}"
             class="bg-blue-500 text-white px-2 py-1 rounded text-sm">Edit</a>
          <form action="{{ route('blood.destroy', $d->id) }}" method="POST" class="inline">
            @csrf @method('DELETE')
            <button class="bg-red-500 text-white px-2 py-1 rounded text-sm"
                    onclick="return confirm('Delete this?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
</x-app-layout>
