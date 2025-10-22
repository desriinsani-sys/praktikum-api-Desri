@extends('layouts.app')




@section('content')

<!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Mahasiswa</h1>
                        <a href="{{ route('datamahasiswa.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i>Tambah Data</a>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nomer</th>
                                            <th>Nama Mahasiswa</th>
                                            <th>NIM</th>
                                            <th>Tahun Aktif Mahasiswa</th>
                                            <th>Alamat Mahasiswa</th>
                                            <th>Nomer Handphone Mahasiswa</th>
                                            
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nomer</th>
                                            <th>Nama Mahasiswa</th>
                                            <th>NIM</th>
                                            <th>Tahun Aktif Mahasiswa</th>
                                            <th>Alamat Mahasiswa</th>
                                            <th>Nomer Handphone Mahasiswa</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>DESRI INSANI</td>
                                            <td>2255201016</td>
                                            <td>2022-2026 </td>
                                            <td>BANGKINANG KOTA</td>
                                            <td>082189128188</td>
                                      
                                    </tbody>

                                     <tbody>
                                        <tr>
                                            <td>2.</td>
                                            <td>AGUS SALIM</td>
                                            <td>2255201010</td>
                                            <td>2022-2026 </td>
                                            <td>BANGKINANG KOTA</td>
                                            <td>082111222344</td>
                                      
                                    </tbody>

                                     <tbody>
                                        <tr>
                                            <td>3.</td>
                                            <td>ARSI DEWI SAPUTRI</td>
                                            <td>2255201002</td>
                                            <td>2022-2026 </td>
                                            <td>KUALU NENAS</td>
                                            <td>082189128188</td>
                                      
                                    </tbody>


                                     <tbody>
                                        <tr>
                                            <td>4.</td>
                                            <td>ALMAN AZIZI</td>
                                            <td>2255201001</td>
                                            <td>2022-2026 </td>
                                            <td>BANGKINANG SEBERANG</td>
                                            <td>082189128188</td>
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

@endsection