@extends('layouts.app')




@section('content')

<!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Dosen</h1>
                        <a href="{{ route('datadosen.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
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
                                            <th>Nama Dosen</th>
                                            <th>NIP Dosen</th>
                                            <th>Alamat</th>
                                            <th>No Handphone</th>
                                            
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nomer</th>
                                            <th>Nama Dosen</th>
                                            <th>NIP Dosen</th>
                                            <th>Alamat</th>
                                            <th>No Handphone</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>Ir.Hidayati Rusnedy, S.T</td>
                                            <td>1004059702</td>
                                            <td>SALO</td>
                                            <td>082182934822</td>
                                    </tbody>

                                     <tbody>
                                        <tr>
                                            <td>2.</td>
                                            <td>Safni Marwa, S.T. M.Sc</td>
                                            <td>1026067802</td>
                                            <td>BANGKINANG</td>
                                            <td>082182934822</td>                                      
                                    </tbody>

                                     <tbody>
                                        <tr>
                                            <td>3.</td>
                                            <td>R. Joko Mursidho, S.T, M.Phil </td>
                                            <td>1021109102.</td>
                                            <td>LIPAT KAIN</td>
                                            <td>082182934822</td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

@endsection