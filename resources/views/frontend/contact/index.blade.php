@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area">
            <div class="container">
                <h1 class="page-title text-center">Contact Us</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 col-lg-4 mb-5">
                        <div class="contact-address-card p-4 bg-white rounded h-100">
                            @foreach ($addresses as $address)
                                <p>{!! $address->address !!}</p>
                            @endforeach

                            {{-- WhatsApp & WeChat Buttons --}}
                            <div class="d-flex gap-3 mt-3">
                                {{-- WhatsApp --}}
                                <a href="https://wa.me/8801711202170" target="_blank" rel="noopener noreferrer"
                                   title="WhatsApp"
                                   style="display:inline-flex; align-items:center; justify-content:center;
                                          width:52px; height:52px; border-radius:8px;
                                          background-color:#25D366; color:#fff;
                                          text-decoration:none; font-size:26px; border: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="white">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.116.554 4.103 1.523 5.824L.057 23.882a.5.5 0 00.61.641l6.256-1.641A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.9a9.866 9.866 0 01-5.031-1.378l-.36-.214-3.733.979 1.005-3.645-.236-.374A9.872 9.872 0 012.1 12C2.1 6.53 6.53 2.1 12 2.1c5.47 0 9.9 4.43 9.9 9.9 0 5.47-4.43 9.9-9.9 9.9z"/>
                                    </svg>
                                </a>

                                {{-- WeChat --}}
                                <button onclick="document.getElementById('wechatModal').style.display='flex'"
                                   title="WeChat"
                                   style="display:inline-flex; align-items:center; justify-content:center;
                                          width:52px; height:52px; border-radius:8px;
                                          background-color:#07C160; color:#fff;
                                          cursor:pointer; font-size:26px; border: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="white">
                                        <path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 01.213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.295.295a.326.326 0 00.167-.054l1.903-1.114a.864.864 0 01.717-.098 10.16 10.16 0 002.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-3.897-6.348-7.601-6.348zM5.785 5.991c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 01-1.162 1.178A1.17 1.17 0 014.623 7.17c0-.651.52-1.18 1.162-1.18zm5.813 0c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 01-1.162 1.178 1.17 1.17 0 01-1.162-1.178c0-.651.52-1.18 1.162-1.18zm5.34 2.867c-1.797-.052-3.746.512-5.28 1.786-1.72 1.428-2.687 3.72-1.78 6.22.942 2.453 3.666 4.229 6.884 4.229.826 0 1.622-.12 2.361-.336a.722.722 0 01.598.082l1.584.926a.272.272 0 00.14.047c.137 0 .248-.11.248-.248 0-.06-.023-.12-.04-.177l-.327-1.233a.582.582 0 01-.023-.156.49.49 0 01.201-.398C23.024 18.48 24 16.82 24 14.98c0-3.21-2.931-5.837-7.062-6.122zm-3.518 3.766c.533 0 .966.441.966.983a.974.974 0 01-.966.983.974.974 0 01-.966-.983c0-.542.433-.983.966-.983zm6.35 0c.533 0 .965.441.965.983a.974.974 0 01-.965.983.974.974 0 01-.966-.983c0-.542.433-.983.966-.983z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7 col-lg-8 mb-5">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('front.contact.store') }}" method="POST">
                            @csrf
                            @method('post')
                            <div class="contact-form-card p-4 bg-white rounded h-100">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="text" placeholder="Full Name" class="form-control"
                                                name="name" value="{{ old('name') }}">
                                            @error('name')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="text" placeholder="Company Name" class="form-control"
                                                name="company" value="{{ old('company') }}">
                                            @error('company')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="text" placeholder="Phone" class="form-control" name="phone"
                                                value="{{ old('phone') }}">
                                            @error('phone')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <input type="Email" placeholder="Email" class="form-control" name="email"
                                                value="{{ old('email') }}">
                                            @error('email')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <input type="text" placeholder="Subject" class="form-control" name="subject"
                                        value="{{ old('subject') }}">
                                    @error('subject')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <textarea class="form-control h-120" placeholder="Writes Your Thoughts..." name="message">{{ old('message') }}</textarea>
                                    @error('message')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="submit-btn-wrap">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3">Send Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="map-card bg-white p-3 rounded">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7304.0397868069595!2d90.396628!3d23.74667!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b896f3b0c745%3A0x9faa75136355666c!2sBANGLADESH%20CERAMIC%20MANUFACTURERS%20%26%20EXPORTERS%20ASSOCIATION!5e0!3m2!1sen!2sus!4v1717856772563!5m2!1sen!2sus"
                        height="400" style="border:0;width:100%" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    </main>

    {{-- WeChat QR Code Modal --}}
    <div id="wechatModal"
         onclick="if(event.target===this)this.style.display='none'"
         style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
                background:rgba(0,0,0,0.6); z-index:9999;
                align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:16px; padding:32px 24px;
                    max-width:320px; width:90%; text-align:center; position:relative;
                    box-shadow:0 20px 60px rgba(0,0,0,0.3);">

            {{-- Close Button --}}
            <button onclick="document.getElementById('wechatModal').style.display='none'"
                    style="position:absolute; top:12px; right:16px; background:none;
                           border:none; font-size:22px; cursor:pointer; color:#999; line-height:1;">
                &times;
            </button>

            {{-- WeChat Logo --}}
            <div style="margin-bottom:12px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="#07C160">
                    <path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 01.213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.295.295a.326.326 0 00.167-.054l1.903-1.114a.864.864 0 01.717-.098 10.16 10.16 0 002.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-3.897-6.348-7.601-6.348zM5.785 5.991c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 01-1.162 1.178A1.17 1.17 0 014.623 7.17c0-.651.52-1.18 1.162-1.18zm5.813 0c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 01-1.162 1.178 1.17 1.17 0 01-1.162-1.178c0-.651.52-1.18 1.162-1.18zm5.34 2.867c-1.797-.052-3.746.512-5.28 1.786-1.72 1.428-2.687 3.72-1.78 6.22.942 2.453 3.666 4.229 6.884 4.229.826 0 1.622-.12 2.361-.336a.722.722 0 01.598.082l1.584.926a.272.272 0 00.14.047c.137 0 .248-.11.248-.248 0-.06-.023-.12-.04-.177l-.327-1.233a.582.582 0 01-.023-.156.49.49 0 01.201-.398C23.024 18.48 24 16.82 24 14.98c0-3.21-2.931-5.837-7.062-6.122zm-3.518 3.766c.533 0 .966.441.966.983a.974.974 0 01-.966.983.974.974 0 01-.966-.983c0-.542.433-.983.966-.983zm6.35 0c.533 0 .965.441.965.983a.974.974 0 01-.965.983.974.974 0 01-.966-.983c0-.542.433-.983.966-.983z"/>
                </svg>
            </div>

            <h6 style="font-weight:700; margin-bottom:4px; color:#222;">Scan to Add on WeChat</h6>
            <p style="font-size:13px; color:#888; margin-bottom:16px;">Zahedi Hassan Chowdhury<br>BCMEA, Dhaka, Bangladesh</p>

            {{-- QR Code Image --}}
            <img src="{{ asset('assets/img/We_Chat_QR.jpeg') }}"
            
                 alt="WeChat QR Code"
                 style="width:100%; max-width:240px; border-radius:8px; border:1px solid #eee;">

            <p style="font-size:12px; color:#aaa; margin-top:12px; margin-bottom:0;">
                Open WeChat → Scan QR Code
            </p>
        </div>
    </div>

@endsection