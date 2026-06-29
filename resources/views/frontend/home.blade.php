@extends('frontend.layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            @foreach($sliders as $slider)
            <div class="swiper-slide">
                <div class="hero-slide-bg" style="background-image: url('{{ $slider->image === 'sliders/default.jpg' ? 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=2000' : ($slider->image === 'sliders/default2.jpg' ? 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&q=80&w=2000' : asset('storage/'.$slider->image)) }}')">
                    <div class="hero-overlay"></div>
                </div>
                <div class="container hero-content-wrapper">
                    <div class="hero-content">
                        <div class="hero-badge">Welcome to SRJ Heatt Exchangers India Pvt. Ltd.</div>
                        <div class="hero-text-block">
                            <h1 class="hero-title">{{ $slider->title }}</h1>
                            <p class="hero-subtitle">{{ $slider->subtitle }}</p>
                        </div>
                        @if($slider->btn_text)
                        <a href="{{ $slider->btn_link }}" class="btn btn-primary mt-4" style="background-color: #2b3a55; border-radius:0;">{{ $slider->btn_text }}</a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
    const swiper = new Swiper('.heroSwiper', {
        direction: 'vertical',
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        }
    });
</script>
@endpush

<!-- About Intro Section -->
<section class="relative py-20 lg:py-32 overflow-hidden bg-gradient-to-br from-slate-50 to-slate-100">
    <!-- Decorative background elements -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 transform -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 transform translate-x-1/4 translate-y-1/4"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            <!-- Text Content -->
            <div class="w-full lg:w-1/2 space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-semibold text-sm tracking-wide uppercase shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    About SRJ
                </div>
                
                <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight">
                    Leading Plate Heat Exchanger <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-teal-500">Manufacturers</span> in India
                </h2>
                
                <p class="text-lg text-slate-600 leading-relaxed">
                    SRJ Heatt Exchangers India Pvt. Ltd. is one of the premier plate heat exchanger manufacturers and suppliers in India. With more than 17 years of experience, we specialize in designing and manufacturing high-performance industrial PHE systems for multiple industries globally.
                </p>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200">
                    <div class="group p-4 rounded-2xl bg-white shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 text-center lg:text-left">
                        <h3 class="text-3xl font-black text-slate-800 group-hover:text-blue-600 transition-colors">17<span class="text-blue-500">+</span></h3>
                        <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1 uppercase tracking-wider">Years Exp.</p>
                    </div>
                    <div class="group p-4 rounded-2xl bg-white shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 text-center lg:text-left">
                        <h3 class="text-3xl font-black text-slate-800 group-hover:text-teal-500 transition-colors">2K<span class="text-teal-500">+</span></h3>
                        <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1 uppercase tracking-wider">Clients</p>
                    </div>
                    <div class="group p-4 rounded-2xl bg-white shadow-sm hover:shadow-md transition-all duration-300 border border-slate-100 text-center lg:text-left">
                        <h3 class="text-3xl font-black text-slate-800 group-hover:text-orange-500 transition-colors">100<span class="text-orange-500">%</span></h3>
                        <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1 uppercase tracking-wider">Quality</p>
                    </div>
                </div>
                
                <div class="pt-4 text-center lg:text-left">
                    <a href="{{ route('about') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all duration-300 bg-slate-900 border border-transparent rounded-xl hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 group">
                        Discover More
                        <svg class="w-5 h-5 ml-2 -mr-1 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
            
            <!-- Image / Media Content -->
            <div class="w-full lg:w-1/2 relative group px-4 lg:px-0">
                <div class="absolute inset-0 bg-gradient-to-tr from-blue-500 to-teal-400 rounded-3xl transform rotate-3 scale-105 opacity-20 group-hover:rotate-6 group-hover:scale-110 transition-all duration-500 ease-out hidden sm:block"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform transition-transform duration-500 group-hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1613665813446-82a78c468a1d?auto=format&fit=crop&w=800&q=80" alt="Heat Exchangers Manufacturing" class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-105">
                    
                    <!-- Floating overlay card -->
                    <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 bg-white/90 backdrop-blur-md p-4 sm:p-6 rounded-2xl shadow-lg border border-white/50 transform sm:translate-y-4 sm:opacity-0 sm:group-hover:translate-y-0 sm:group-hover:opacity-100 transition-all duration-500 delay-100">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.966 11.966 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-bold text-sm sm:text-base">ISO 9001:2015</h4>
                                <p class="text-xs sm:text-sm text-slate-600">Certified Manufacturing</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">OUR PRODUCTS</span>
            <h2 class="section-title">Explore Our Range of Heat Exchangers</h2>
        </div>
        <div class="grid grid-3">
            @foreach($categories as $category)
            <div class="card category-card text-center">
                <div class="card-icon">
                    <i class="{{ $category->icon ?? 'fas fa-cogs' }}"></i>
                </div>
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->description }}</p>
                <a href="{{ route('products.category', $category->slug) }}" class="btn-link">View Products <i class="fas fa-arrow-right"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section text-white bg-dark">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">OUR SERVICES</span>
            <h2 class="section-title text-white">Comprehensive Engineering Services</h2>
        </div>
        <div class="grid grid-4">
            @foreach($services as $service)
            <div class="card service-card">
                <i class="{{ $service->icon }} fa-3x text-accent mb-3"></i>
                <h3 class="text-white">{{ $service->title }}</h3>
                <p class="text-gray">{{ $service->short_description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">TESTIMONIALS</span>
            <h2 class="section-title">What Our Clients Say</h2>
        </div>
        <div class="grid grid-2">
            @foreach($testimonials as $testimonial)
            <div class="testimonial-card">
                <div class="stars text-gold mb-2">
                    @for($i=1; $i<=5; $i++)
                        <i class="fas fa-star {{ $i <= $testimonial->rating ? '' : 'text-gray' }}"></i>
                    @endfor
                </div>
                <p class="review-text">"{{ $testimonial->review }}"</p>
                <div class="client-info mt-3">
                    <h4>{{ $testimonial->name }}</h4>
                    <p class="text-sm text-gray">{{ $testimonial->company }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section bg-accent text-center text-white">
    <div class="container">
        <h2 class="section-title text-white">Need a Customized Plate Heat Exchanger?</h2>
        <p class="mb-4">Contact our engineering team to get the best price and technical support.</p>
        <a href="{{ route('contact') }}" class="btn btn-dark btn-lg">Request a Quote Now</a>
    </div>
</section>

@endsection
