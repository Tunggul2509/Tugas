<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 0 20px;">
    @include('layouts.header')

@extends('layouts.app')

@section('title', 'Data Diri Alfiyan Fadli')
<div class="container mt-5" style="max-width: 960px; margin: 0 auto; padding: 20px;">
    <h1 class="mb-4" style="font-size: 36px; font-weight: bold; color: #113267; text-align: center;">
        DATA DIRI
    </h1>

    <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <table class="table table-bordered">
            <tr>
                <th>Nama: </th>
                <td>Tunggul Ali Mukti</td>
            </tr>
            <tr>
                <th>Alamat: </th>
                <td>Babadan, Banjarnegara, JawaTengah</td>
            </tr>
            <tr>
                <th>Hobi: </th>
                <td>Apasaja yang penting happy</td>
            </tr>
            <tr>
                <th>Status: </th>
                <td>Mahasiswa TI Unsiq 2023</td>
            </tr>
        </table>
    </div>
</div>
@section('content')

@endsection
</body>

 @include('layouts.footer')
