@extends('layouts.app')



@section('content')
<!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data Fakultas</h1>
                        <a href="{{ route('datafakultas.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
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
                                            <th>No</th>
                                            <th>Kode Fakultas</th>
                                            <th>Nama Fakultas</th>
                                            <th>Dekan Fakultas</th>
                                            
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        <tr>
                                            <th>1.</th>
                                            <th>2521</th>
                                            <th>TEKNIK</th>
                                            <th>EMON AZRIADI S.T, M.Sc.E.</th>
                                           
                                        </tr>
                                      
                                    </tbody>

                                     <tbody>
                                        <tr>
                                            <th>2.</th>
                                            <th>2003</th>
                                            <th>HUKUM</th>
                                            <th>Dr. Ratna Riyanti, S.H., M.H.</th>
                                           
                                        </tr>
                                      
                                    </tbody>

                                        <tbody>
                                        <tr>
                                            <th>3.</th>
                                            <th>2109</th>
                                            <th>ILMU KESEHATAN</th>
                                            <th> Dewi Anggriani Harahap, M.Keb</th>
                                           
                                        </tr>
                                      
                                    </tbody>

                                    <tbody>
                                        <tr>
                                            <th>4.</th>
                                            <th>2180</th>
                                            <th>KEGURUAN DAN ILMU PENDIDIKAN</th>
                                            <th>Dr. Nurmalina, M.Pd</th>
                                           
                                        </tr>
                                      
                                    </tbody>

                                    <tbody>
                                        <tr>
                                            <th>5.</th>
                                            <th>2176</th>
                                            <th>ILMU HAYATI</th>
                                            <th>Dr. Syamsul Bachry, M.Si</th>
                                           
                                        </tr>
                                      
                                    </tbody>

                                    <tbody>
                                        <tr>
                                            <th>6.</th>
                                            <th>2176</th>
                                            <th>PENDIDIKAN AGAMA ISLAM</th>
                                            <th>Prof. Amir Lutfi</th>
                                           
                                        </tr>
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


@endsection
