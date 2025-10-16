<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Unik</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Kecamatan</th>
            <th>Kelurahan</th>
            <th>Tgl Diagnosis</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Jittered Latitude</th>
            <th>Jittered Longitude</th>
            <th>KDE</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['No'] }}</td>
            <td>{{ $row['ID_Unik'] }}</td>
            <td>{{ $row['Umur'] }}</td>
            <td>{{ $row['Jenis_Kelamin'] }}</td>
            <td>{{ $row['Kecamatan'] }}</td>
            <td>{{ $row['Kelurahan'] }}</td>
            <td>{{ $row['Tgl_Diagnosis'] }}</td>
            <td>{{ $row['Latitude'] }}</td>
            <td>{{ $row['Longitude'] }}</td>
            <td>{{ $row['Jittered_Latitude'] }}</td>
            <td>{{ $row['Jittered_Longitude'] }}</td>
            <td>{{ $row['KDE'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
