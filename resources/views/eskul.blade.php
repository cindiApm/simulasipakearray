<x-navbar />
      <!-- KONTEN BERITA-->
        <!--POTO-->
      <div class="container my-5">
        <h2 class="text-center mb-4">Ekstrakurikuler</h2>
      <div class="row g-4">
        <!-- PASKIBRA -->
        @foreach ($data as $item)
        <div class="col-md-4 col-sm-6">
          <div class="card h-100 shadow-lg border-0 rounded-3 p-3">
            <img src="{{ $item->foto }}" class="img-fluid mx-auto d-block mb-3" alt="Logo TJKT" style="width:80px; height:auto;">
            <div class="card-body text-center">
              <h5 class="card-title">{{$item->nama_eskul}}</h5>
            </div>
          </div>
        </div>  
        @endforeach
  </div>
</div>
        <!--TUTUP-->
<x-footer />
