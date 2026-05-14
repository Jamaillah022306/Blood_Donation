<!DOCTYPE html>
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    h1 { color: #880000; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th { background: #880000; color: white; padding: 8px; }
    td { border: 1px solid #ccc; padding: 6px; }
    .summary { display: flex; gap: 10px; margin: 15px 0; }
    .card { background: #ffeaea; padding: 10px; border-radius: 5px; text-align: center; }
  </style>
</head>
<body>
  <h1>Blood Donation Report</h1>
  <p>Date Generated: {{ $date }}</p>
  <h3>Blood Type Summary</h3>
  <table>
    <thead>
      <tr>
        <th>Blood Type</th><th>Total Bags</th>
        <th>Available</th><th>Used</th><th>Expired</th>
      </tr>
    </thead>
    <tbody>
      @foreach($byType as $row)
      <tr>
        <td>{{ $row->blood_type }}</td>
        <td>{{ $row->total_bags }}</td>
        <td>{{ $row->avail_bags }}</td>
        <td>{{ $row->used_bags }}</td>
        <td>{{ $row->expired_bags }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <h3>All Donation Records</h3>
  <table>
    <thead>
      <tr>
        <th>#</th><th>Donor</th><th>Blood Type</th><th>Bags</th><th>Status</th><th>Date</th>
      </tr>
    </thead>
    <tbody>
      @foreach($donations as $d)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->donor_name }}</td>
        <td>{{ $d->blood_type }}</td>
        <td>{{ $d->bags }}</td>
        <td>{{ $d->status }}</td>
        <td>{{ $d->donation_date }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
