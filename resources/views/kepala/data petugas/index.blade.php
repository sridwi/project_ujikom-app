@extends('layouts.main')
@section('content')
<div class="data-petugas">
<div class="data-petugas-container">
    <header class="header-content">
        <h2>Data Petugas</h2>
        <div class="actions-wrapper">
            <div class="search-bar">
                <i class="icon-search"></i>
                <input type="text" placeholder="Cari Petugas...">
            </div>
            <button class="btn-tambah-petugas">+</button>
        </div>
    </header>

    <div class="card-white-table">
        <table class="table-petugas">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nama</th>
                    <th>J.Kel</th>
                    <th>Alamat</th>
                    <th>No.Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Dinda</td>
                    <td>P</td>
                    <td>Banjar</td>
                    <td>0859-3342-1987</td>
                    <td>
                        <button class="btn-action-view">
                             <i class="eye-icon"></i> </button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Ridho</td>
                    <td>L</td>
                    <td>Ciamis</td>
                    <td>0838-3906-2243</td>
                    <td>
                        <button class="btn-action-view">
                             <i class="eye-icon"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection