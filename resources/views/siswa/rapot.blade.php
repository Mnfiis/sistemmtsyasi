@extends('template_backend.home')
@section('heading', 'Nilai Rapot')
@section('page')
  <li class="breadcrumb-item active">Nilai Rapot</li>
@endsection
@section('content')
<div class="col-md-12">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Nilai Rapot Siswa</h3>
      </div>

        @csrf
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
                <table class="table" style="margin-top: -10px;">
                    <tr>
                        <td>No Induk Siswa</td>
                        <td>:</td>
                        <td>{{ Auth::user()->no_induk }}</td>
                    </tr>
                    <tr>
                        <td>Nama Siswa</td>
                        <td>:</td>
                        <td class="text-capitalize">{{ Auth::user()->name }}</td>
                    </tr>
                    <tr>
                        <td>Nama Kelas</td>
                        <td>:</td>
                        <td>{{ $kelas->nama_kelas }}</td>
                    </tr>
                    <tr>
                        <td>Wali Kelas</td>
                        <td>:</td>
                        <td>{{ $kelas->guru->nama_guru }}</td>
                    </tr>

                    @php
                        $bulan = date('m');
                        $tahun = date('Y');
                    @endphp

                    <tr>
                        <td>Semester</td>
                        <td>:</td>
                        <td>
                            @if ($bulan > 6)
                                Semester Ganjil
                            @else
                                Semester Genap
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Tahun Pelajaran</td>
                        <td>:</td>
                        <td>
                            @if ($bulan > 6)
                                {{ $tahun }}/{{ $tahun+1 }}
                            @else
                                {{ $tahun-1 }}/{{ $tahun }}
                            @endif
                        </td>
                    </tr>
                </table>
                <hr>
            </div>
            
            <div class="col-md-12">
                <div class="row">

                    {{-- ================== SIKAP (DISEMBUNYIKAN) ================== --}}
                    {{--
                    <div class="col-12 mb-3">
                        <h4 class="mb-3">A. Sikap</h4>

                        @if ($Spai && $Sppkn)
                            @php
                                $sikap = ((($Spai->sikap_1 + $Spai->sikap_2 + $Spai->sikap_3) / 3) + (($Sppkn->sikap_1 + $Sppkn->sikap_2 + $Sppkn->sikap_3) / 3)) / 2;
                                $sikap = (int) $sikap;
                            @endphp

                            @if ($sikap == 4)
                                <div class="alert alert-success">
                                    <h5>Sangat Baik!</h5>
                                    Students show very good attitude.
                                </div>
                            @elseif ($sikap == 3)
                                <div class="alert alert-success">
                                    <h5>Baik!</h5>
                                    Students show good manners.
                                </div>
                            @elseif ($sikap == 2)
                                <div class="alert alert-success">
                                    <h5>Cukup!</h5>
                                    Students show sufficient attitude.
                                </div>
                            @else
                                <div class="alert alert-success">
                                    <h5>Kurang!</h5>
                                    Students show lack of attitude.
                                </div>
                            @endif

                        @else
                            <div class="alert alert-warning">
                                <h5>Warning!</h5>
                                Nilai sikap belum tersedia
                            </div>
                        @endif
                    </div>
                    --}}
                    {{-- =========================================================== --}}

                    <div class="col-12 mb-3">
                        <h4 class="mb-3">Pengetahuan dan Keterampilan</h4>

                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th rowspan="2">No.</th>
                                    <th rowspan="2">Mata Pelajaran</th>
                                    <th rowspan="2">KKM</th>
                                    <th colspan="3">Pengetahuan</th>
                                    <th colspan="3">Keterampilan</th>
                                </tr>
                                <tr>
                                    <th>Nilai</th>
                                    <th>Predikat</th>
                                    <th>Deskripsi</th>
                                    <th>Nilai</th>
                                    <th>Predikat</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mapel as $val => $data)
                                    @php $data = $data[0]; @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->mapel->nama_mapel }}</td>
                                        <td>{{ $data->kkm($data->guru_id) }}</td>
                                        <td>{{ $data->nilai($val)['p_nilai'] }}</td>
                                        <td>{{ $data->nilai($val)['p_predikat'] }}</td>
                                        <td>{{ $data->nilai($val)['p_deskripsi'] }}</td>
                                        <td>{{ $data->nilai($val)['k_nilai'] }}</td>
                                        <td>{{ $data->nilai($val)['k_predikat'] }}</td>
                                        <td>{{ $data->nilai($val)['k_deskripsi'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
            
          </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $("#RapotSiswa").addClass("active");
</script>
@endsection