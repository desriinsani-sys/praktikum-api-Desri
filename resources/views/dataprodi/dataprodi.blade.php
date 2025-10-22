@extends('layouts.app')

@section('content')

<!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Prodi</h1>
                        <a href="{{ route('dataprodi.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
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
                                            <th>Kode Prodi</th>
                                            <th>Nama Prodi</th>
                                            <th>Dosen Prodi</th>
                                            
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>Nomer</th>
                                            <th>Kode Prodi</th>
                                            <th>Nama Prodi</th>
                                            <th>Dosen Prodi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>1912</td>
                                            <td>TEKNIK INFROMATIKA</td>
                                            <td>
                                                <li> Safni Marwa, S.T. M.Sc </li>
                                                <li> Ir.Hidayati Rusnedy, S.T </li>
                                                <li> R. Joko Mursidho, S.T, M.Phil </li>  
                                            </td>
                                        </tr>

                                    </tbody>

                                    <tbody>
                                        <tr>
                                            <td>2.</td>
                                            <td>2104</td>
                                            <td>TEKNIK SIPIL</td>
                                            <td>
                                                <li>Beny Setiawan, MT </li>
                                                <li> Hanantatur, MT </li>
                                                <li> Dana Aswara, ST., M. S. </li>  
                                            </td>
                                        </tr>

                                        </tbody>
                                            <td>3.</td>
                                            <td>2125</td>
                                            <td>TEKNIK INDUSTRI</td>
                                            <td>
                                                <li>Resy Kumala Sari, S.T., M.S.,   </li>
                                                <li> Lailatul Syifa Tanjung, S.T., M.T., </li>
                                                <li> Yesi Yusmita, S.SI., M.SC., </li>  
                                            </td>
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

@endsection