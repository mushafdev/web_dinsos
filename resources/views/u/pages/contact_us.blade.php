
@extends('u.layouts.master')


@section('content')

<section  class="py-5" id="check">
    <div class="container">
      <div class="row d-flex justify-content-center">
            <div class="col-md-12">
                <h3 class="display-4 fw-semibold">
                    Kontak <span class="text-info">Kami</span>
                </h3>
            </div>
      </div>

    </div>
</section>

<section class="mb-5 pb-5">
  <div class="container">
      <div class="row g-5">
          <div class="col-lg-5">
              <div class="info-box">
                  <h5 class="text-info"><i class="bi bi-geo-alt-fill me-2"></i> Address</h5>
                  <p>{{setting()->alamat}}</p>
              </div>
              <div class="info-box">
                  <h5 class="text-info"><i class="bi bi-envelope-fill me-2"></i> Email</h5>
                  <p>{{setting()->email}}</p>
              </div>
              <div class="info-box">
                  <h5 class="text-info"><i class="bi bi-telephone-fill me-2"></i> Phone</h5>
                  <p>{{setting()->telp}}</p>
              </div>
              <div>
                <h5 class="text-info">Keep In Touch</h5>
                  <ul class="list-icon">
                    <li><a href="#" class="text-primary"><i class="bi bi-facebook"></i></a></li>
                    <li><a href="#" class="text-primary"><i class="bi bi-gitlab"></i></a></li>
                    <li><a href="#" class="text-primary"><i class="bi bi-github"></i></a></li>
                    <li><a href="#" class="text-primary"><i class="bi bi-send"></i></a></li>
                    <li><a href="#" class="text-primary"><i class="bi bi-instagram"></i></a></li>
                    <li><a href="#" class="text-primary"><i class="bi bi-threads"></i></a></li>
                  </ul>
              </div>
              <div>
                {!!setting()->maps!!}
              </div>
          </div>

          <div class="col-lg-7">
            <div class="contact-form box">
                <h2 class="mb-4">Send a Message</h2>

                    @if (session()->has('success'))
                        <div class="alert alert-success color-success"><i class="bi bi-check-circle"></i> 
                            {{ session('success') }}</div>
                    @endif

                    @if($errors->has('error_message'))
                        <div class="alert alert-danger" role="alert">
                            <p class="text-danger">{{ $errors->first('error_message') }}</p>
                        </div>
                    @endif

              
                <form action="{{route('contact-us.store')}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Your Name" value="{{old('nama')}}" required>
                        @if($errors->has('nama'))
                            <p class="text-danger">{{ $errors->first('nama') }}</p>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="{{old('email')}}" required>
                        @if($errors->has('email'))
                            <p class="text-danger">{{ $errors->first('email') }}</p>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" value="{{old('subject')}}" required>
                        @if($errors->has('subject'))
                            <p class="text-danger">{{ $errors->first('subject') }}</p>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Write your message..." required >{{old('message')}}</textarea>
                        @if($errors->has('message'))
                            <p class="text-danger">{{ $errors->first('message') }}</p>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-warning rounded-pill text-white ">Send Message</button>
                </form>
            </div>
        </div>
      </div>
  </div>
</section>




@endsection