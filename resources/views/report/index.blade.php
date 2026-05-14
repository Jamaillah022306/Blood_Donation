<x-app-layout>
<x-slot name="header"><h2>Blood Reports</h2></x-slot>
<div class="py-6 max-w-5xl mx-auto px-4">

  <!-- Summary Cards -->
  <div style="display:flex; gap:16px; margin-bottom:24px;">
    <div style="flex:1; background:#fee2e2; padding:16px; border-radius:8px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
      <div style="font-size:2rem; font-weight:bold; color:#b91c1c;">{{ $total }}</div>
      <div style="color:#6b7280; margin-top:4px;">Total Records</div>
    </div>
    <div style="flex:1; background:#dcfce7; padding:16px; border-radius:8px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
      <div style="font-size:2rem; font-weight:bold; color:#15803d;">{{ $available }}</div>
      <div style="color:#6b7280; margin-top:4px;">Available Bags</div>
    </div>
    <div style="flex:1; background:#dbeafe; padding:16px; border-radius:8px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
      <div style="font-size:2rem; font-weight:bold; color:#1d4ed8;">{{ $used }}</div>
      <div style="color:#6b7280; margin-top:4px;">Used Bags</div>
    </div>
    <div style="flex:1; background:#f3f4f6; padding:16px; border-radius:8px; text-align:center; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
      <div style="font-size:2rem; font-weight:bold; color:#374151;">{{ $expired }}</div>
      <div style="color:#6b7280; margin-top:4px;">Expired Bags</div>
    </div>
  </div>

  <!-- Header with Export Button -->
   <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
     <h3 class="font-bold text-xl">Blood Type Summary</h3>
     <a href="{{ route('report.pdf') }}" style="background:#b91c1c; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:bold;">Export PDF</a>
    </div>

  <!-- Blood Type Summary -->
  <table class="w-full border-collapse border border-gray-300 mb-6">
    <thead class="bg-red-700 text-white">
      <tr>
        <th class="p-2 border">Blood Type</th>
        <th class="p-2 border">Total Bags</th>
        <th class="p-2 border">Available</th>
        <th class="p-2 border">Used</th>
        <th class="p-2 border">Expired</th>
      </tr>
    </thead>
    <tbody>
      @foreach($byType as $row)
      <tr class="hover:bg-gray-50">
        <td class="p-2 border font-bold text-red-700 text-center">{{ $row->blood_type }}</td>
        <td class="p-2 border text-center">{{ $row->total_bags }}</td>
        <td class="p-2 border text-center">{{ $row->avail_bags }}</td> {{-- fixed --}}
        <td class="p-2 border text-center">{{ $row->used_bags }}</td>
        <td class="p-2 border text-center">{{ $row->expired_bags }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <!-- All Donation Records -->
  <h3 class="font-bold text-xl mb-2 mt-6">All Donation Records</h3>
  <table class="w-full border-collapse border border-gray-300 mb-6">
    <thead class="bg-red-700 text-white">
        <tr>
            <th class="p-2 border">#</th>
            <th class="p-2 border">Donor Name</th>
            <th class="p-2 border">Blood Type</th>
            <th class="p-2 border">Bags</th>
            <th class="p-2 border">Status</th>
            <th class="p-2 border">Date</th>
        </tr>
    </thead>
    <tbody>
      @foreach($donations as $d)
      <tr class="hover:bg-gray-50">
        <td class="p-2 border">{{ $loop->iteration }}</td>
        <td class="p-2 border">{{ $d->donor_name }}</td>
        <td class="p-2 border">{{ $d->blood_type }}</td>
        <td class="p-2 border">{{ $d->bags }}</td>
        <td class="p-2 border">{{ $d->status }}</td>
        <td class="p-2 border">{{ $d->donation_date }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

</div>
</x-app-layout>