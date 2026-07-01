@extends('layouts.frontend')

@section('title', 'Contact Us - ' . config('app.name'))

@section('meta_description', 'Get in touch with us. Send us a message and we will get back to you as soon as possible.')

@section('content')
    <section class="about-hero">
        <div class="container text-center">
            <h1 class="fw-bold" style="font-size: 2.8rem;">Get In <span style="color: var(--pink-primary);">Touch</span></h1>
            <p class="text-white-50 mt-3" style="font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                Have a question, suggestion, or just want to say hello? We'd love to hear from you.
            </p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="contact-info-card">
                        <div class="icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h5>Visit Us</h5>
                        <p>123 Blog Street<br>New York, NY 10001</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card">
                        <div class="icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h5>Email Us</h5>
                        <p>hello@laravelblogs.com<br>support@laravelblogs.com</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card">
                        <div class="icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h5>Call Us</h5>
                        <p>+1 (234) 567-890<br>+1 (234) 567-891</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h3 class="fw-bold mb-4">Send Us a <span style="color: var(--pink-primary);">Message</span></h3>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Your Name" value="{{ old('name') }}" required>
                                        <label for="name"><i class="fas fa-user"></i> Your Name</label>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Your Email" value="{{ old('email') }}" required>
                                        <label for="email"><i class="fas fa-envelope"></i> Your Email</label>
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Subject" value="{{ old('subject') }}" required>
                                        <label for="subject"><i class="fas fa-tag"></i> Subject</label>
                                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-3">
                                        <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" placeholder="Your Message" style="height: 150px;" required>{{ old('message') }}</textarea>
                                        <label for="message"><i class="fas fa-comment"></i> Your Message</label>
                                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-pink btn-lg w-100">
                                        <i class="fas fa-paper-plane"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
