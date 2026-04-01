@extends('layouts.main')
@section('content')
<div class="pengembalian-petugas">
    <h2 class="page-title">Pengembalian</h2>

    <div class="card-main">
        <div class="search-section">
            <input type="text" placeholder="Cari Anggota..." class="input-search">
            <button class="btn-search">Cari</button>
        </div>

        <div class="table-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama</th>
                        <th>Judul Buku</th>
                        <th>Tgl.Kembali</th>
                        <th>Terlambat</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>PB01</td>
                        <td>Dewi Ayu</td>
                        <td>Laskar Pelangi</td>
                        <td>13 Februari 2026</td>
                        <td>0 hari</td>
                        <td>-</td>
                        <td><button class="btn-confirm">Konfirmasi</button></td>
                    </tr>
                    <tr>
                        <td>PB02</td>
                        <td>Rizki</td>
                        <td>Teluk Alaska</td>
                        <td>15 Februari 2026</td>
                        <td>2 hari</td>
                        <td>Rp. 4.000</td>
                        <td><button class="btn-confirm">Konfirmasi</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection