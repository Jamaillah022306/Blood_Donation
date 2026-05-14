<x-app-layout>
    <x-slot name="header">
    @if(session('success'))
       <div style="background:#dcfce7; color:#15803d; padding:12px 16px; margin-bottom:16px; border-radius:6px;">
           {{ session('success') }}
        </div>
    @endif
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Welcome, Jamaillah!') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4">

        <!-- Stat Cards -->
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

        <!-- Blood Donations Table -->
        <div style="background:white; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); padding:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3 style="font-size:1.2rem; font-weight:bold;">Blood Donations</h3>
                <a href="{{ route('blood.create') }}" style="background:#b91c1c; color:white; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:bold;">+ Add Donation</a>
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#b91c1c; color:white;">
                        <th style="padding:10px; text-align:left;">#</th>
                        <th style="padding:10px; text-align:left;">Donor Name</th>
                        <th style="padding:10px; text-align:left;">Blood Type</th>
                        <th style="padding:10px; text-align:left;">Bags</th>
                        <th style="padding:10px; text-align:left;">Status</th>
                        <th style="padding:10px; text-align:left;">Date</th>
                        <th style="padding:10px; text-align:left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donations as $blood)
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td style="padding:10px;">{{ $loop->iteration }}</td>
                        <td style="padding:10px;">{{ $blood->donor_name }}</td>
                        <td style="padding:10px; font-weight:bold; color:#b91c1c;">{{ $blood->blood_type }}</td>
                        <td style="padding:10px;">{{ $blood->bags }}</td>
                        <td style="padding:10px;">{{ $blood->status }}</td>
                        <td style="padding:10px;">{{ $blood->donation_date }}</td>
                        <td style="padding:10px;">
                            <a href="{{ route('blood.edit', $blood->id) }}" style="background:#3b82f6; color:white; padding:4px 10px; border-radius:4px; text-decoration:none; margin-right:4px;">Edit</a>
                            <form action="{{ route('blood.destroy', $blood->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this record?')" style="background:#ef4444; color:white; padding:4px 10px; border-radius:4px; border:none; cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>