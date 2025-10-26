
@extends('u.layouts.master')


@section('content')

<section  class="py-5" id="check">
    <div class="container px-md-5">
      <div class="row d-flex justify-content-center mb-3">
            <div class="col-md-12">
                <h5><span class="text-warning">Product</span> Detail</h5>
            </div>
      </div>
      <div class="row g-5">
        <div class="col-md-3">
            @if(!empty($product->file_gambar))
            <img class="img-fluid" src="{{asset('images/'.Request::segment(2).'/medium/'.$product->file_gambar)}}" style="border-radius:30px; max-height:600px;width:100%;object-fit:cover;">
            @endif
        </div>
        <div class="col-md-6">
            <h5 class=" fw-semibold">
                {{$product->nama}}
            </h5>

            <div class="description">
                <div class="label">
                    <a href="#" class="label-list">{{$product->genre}}</a>
                </div>
            </div>
            <p>
            </p>
            <div class="mt-3">
                <p class="fw-semibold ">Harga : <span class="text-success">Rp. {{number_format($product->harga, 0, ',', '.')}}</span></p>
                <h6>Deskripsi</h6>

                {!!preg_replace('/font-family:[^;"]+;?/i', '', $product->deskripsi)!!}
            </div>
        </div>
        <div class="col-md-3">
            <h4 class="">Order Sekarang Juga</h4>
            <p>Hubungi kontak di bawah untuk info lebih lanjut</p>
            <a href="https://wa.me/{{setting()->wa}}?text=Halo%20saya%20tertarik%20dengan%20produk%20Anda" target="_blank" class="btn btn-success rounded-pill w-100"><i class="bi bi-whatsapp"></i> Kontak Kami</a>
        </div>
      </div>

    </div>
</section>

<section id="info-buku" class="py-5">
    <div class="container">
      <div class="section-title text-center">
        <h2 class="mb-2 ">Buku <span class="text-warning">Lainnya</span></h2>
      </div>
      <div class="row g-4 justify-content-center">
        @foreach ($products as $dt )
        <div class="col-6 col-md-3">
          <div class="blog2colomn-box">
            @if(!empty($dt->file_gambar))
              <img src="{{asset('images/book/thumb/'.$dt->file_gambar)}}"  class="img-fluid mb-0 w-100" alt="{{$dt->nama}}" style="max-height: 300px;object-fit: cover;">
            @else
              <img class="blank-image" src="{{asset('website/assets/images/image-blank.svg')}}"  class="img-fluid mb-0" alt="{{$dt->nama}}" style="max-height: 300px;object-fit: cover;">
              {{-- <div class="me-3"></div> --}}
            @endif
            <div class="blog2colomn-description pt-3">
              <div class="label mb-0">
                  <span  class="label-list">{{$dt->genre}}</span>
              </div>
              <h6>{{$dt->nama}}</h6>
              
              <p class="fw-semibold text-success">Rp. {{number_format($dt->harga, 0, ',', '.');}}</p>
              {{-- <p class="mb-2">SINGLE BLOG HOME – SINGLE BLOG Business Target and Goals By Hendrik Morella May 29,2023 Skill Aenean vel elit scelerisque mauris pellentesque…</p> --}}

              <a href="{{route('product.detail', ['jenis' => 'book', 'slug' => $dt->slug])}}" class="btn btn-primary rounded-pill px-3 mt-3">Baca Lebih Lanjut</a>
            </div>
          </div>
        </div>
        @endforeach
        
      </div>
    </div>
  </section>




@endsection