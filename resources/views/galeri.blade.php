<x-navbar />
<!-- KONTEN GALERI -->
<div class="container my-5">
    <h2 class="text-center mb-4">GALERI</h2>
    <div class="row g-4">
        @foreach ($data as $item)
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <img src="{{ $item->foto }}" class="card-img-top" style="object-fit:cover; height:200px;" alt="">
                </div>
            </div>
        @endforeach
    </div>
</div>
<!-- TUTUP -->
<x-footer />

