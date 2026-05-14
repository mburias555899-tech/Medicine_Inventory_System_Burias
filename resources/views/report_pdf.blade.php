<h1>Medicine Report</h1>

<table border="1" cellpadding="10">

    <tr>
        <th>Medicine Name</th>
        <th>Generic Name</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Expiration Date</th>
        <th>Price</th>
        <th>Expiration Status</th>
    </tr>

    @foreach($medicines as $medicine)

    <tr>
        <td>{{ $medicine->medicine_name }}</td>
        <td>{{ $medicine->generic_name }}</td>
        <td>{{ $medicine->category }}</td>
        <td>{{ $medicine->quantity }}</td>
        <td>{{ $medicine->expiration_date }}</td>
        <td>{{ $medicine->price }}</td>
        <td>
            {{ $medicine->expiration_status == 1 ? 'Not Expired/Valid' : ($medicine->expiration_status == 0 ? 'Expired' : 'Near Expiry') }}
        </td>
    </tr>

    @endforeach

</table>