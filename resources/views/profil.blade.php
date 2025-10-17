<x-navbar />

<!-- AWAL LOGO -->
<div class="card-body text-center my-4">
  <img src="LOGOSMK4.png" class="img-fluid" alt="Logo PPLG">
</div>
<!-- AKHIR LOGO -->

<!-- AWAL DATA POKOK -->
<div class="bg-black p-2 text-white bg-opacity-50 text-center">
  DATA POKOK SMKN 4 TASIKMALAYA
</div>

<div class="container my-4">
  <div class="card shadow border-0">
    <div class="card-body">
      <table class="table table-bordered">
        <tbody>
          <tr>
            <th>Nama Sekolah</th>
            <td>{{ $data['nama_sekolah'] }}</td>
          </tr>
          <tr>
            <th>NPSN</th>
            <td>{{ $data['NPSN'] }}</td>
          </tr>
          <tr>
            <th>Nomor Statistik Sekolah</th>
            <td>{{ $data['Nomor_Statistik_Sekolah'] }}</td>
          </tr>
          <tr>
            <th>Alamat</th>
            <td>{!! nl2br(e($data['Alamat'])) !!}</td>
          </tr>
          <tr>
            <th>Tahun Berdiri</th>
            <td>{{ $data['Tahun_Berdiri'] }}</td>
          </tr>
          <tr>
            <th>Nomor SK Pendirian</th>
            <td>{{ $data['Nomor_SK_Pendirian'] }}</td>
          </tr>
          <tr>
            <th>Lahan/Bangunan</th>
            <td>{!! nl2br(e($data['Lahan/Bangunan'])) !!}</td>
          </tr>
          <tr>
            <th>Akreditasi</th>
            <td>{!! nl2br(e($data['Akreditasi'])) !!}</td>
          </tr>
          <tr>
            <th>Kepala Sekolah</th>
            <td>{!! nl2br(e($data['Kepala_Sekolah'])) !!}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- AKHIR DATA POKOK -->

<x-footer />
