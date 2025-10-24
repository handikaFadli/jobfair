	<!DOCTYPE html>
	<html lang="zxx" class="no-js">
	<head>
		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="img/fav.png">
		<!-- Author Meta -->
		<meta name="author" content="codepixer">
		<!-- Meta Description -->
		<meta name="description" content="">
		<!-- Meta Keyword -->
		<meta name="keywords" content="">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title>JobFair</title>

		<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 
			<!--
			CSS
			============================================= -->
			<link rel="stylesheet" href="{{ asset('asset_landing/css/linearicons.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/font-awesome.min.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/bootstrap.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/magnific-popup.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/nice-select.css') }}">					
			<link rel="stylesheet" href="{{ asset('asset_landing/css/animate.min.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/owl.carousel.css') }}">
			<link rel="stylesheet" href="{{ asset('asset_landing/css/main.css') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('asset_admin/assets/images/logo.ico') }}">

		</head>
		<body>

			  <header id="header" id="home">
			    <div class="container">
			    	<div class="row align-items-center justify-content-between d-flex">
				      <div id="logo">
				        <a href="index.html"><img src="{{ asset('asset_admin/assets/images/logo-jobfair.png') }}" alt="" title="" /></a>
				      </div>
				      <nav id="nav-menu-container">
				        <ul class="nav-menu">
				          <li class="menu-active"><a href="index.html">Home</a></li>
				          <li><a href="about-us.html">Cari Lowongan</a></li>
				          <li><a href="category.html">Kategori</a></li>
				          <li><a href="category.html">Perusahaan</a></li>
				          {{-- <li><a href="price.html">Price</a></li> --}}
				          {{-- <li><a href="blog-home.html">Blog</a></li> --}}
				          {{-- <li><a href="contact.html">Contact</a></li> --}}
				          {{-- <li class="menu-has-children"><a href="">Pages</a> --}}
				            {{-- <ul>
								<li><a href="elements.html">elements</a></li>
								<li><a href="search.html">search</a></li>
								<li><a href="single.html">single</a></li>
				            </ul> --}}
				          </li>
				          {{-- <li><a class="ticker-btn" href="#">Signup</a></li> --}}
				          <li><a class="ticker-btn" href="/login">Login</a></li>				          				          
				        </ul>
				      </nav><!-- #nav-menu-container -->		    		
			    	</div>
			    </div>
			  </header><!-- #header -->


			<!-- start banner Area -->
			<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Job Details				
							</h1>	
							<p class="text-white link-nav"><a href="index.html">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="single.html"> Job Details</a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->
			
			<!-- Start post Area -->
			<section class="post-area section-gap">
				<div class="container">
					<div class="row justify-content-center d-flex">

						<div class="col-lg-8 post-list">
							@php
								$logo = $job->company?->logo ? asset('storage/'.$job->company->logo) : asset('images/company-placeholder.png');
								$tipe = \Illuminate\Support\Str::headline(str_replace('_',' ',$job->tipe));
								$gaji = '—';
								if ($job->tampilkan_gaji && ($job->min_gaji || $job->max_gaji)) {
									$gaji = ($job->min_gaji ? number_format($job->min_gaji,0,',','.') : '—')
												.' - '.
													($job->max_gaji ? number_format($job->max_gaji,0,',','.') : '—')
												.' / '.str_replace('_',' ', $job->periode_gaji);
								}
							@endphp

							{{-- Header ringkas --}}
							<div class="single-post d-flex flex-row">
								<div class="thumb">
									<img src="{{ $logo }}" alt="{{ $job->company?->nama }}" style="width:120px;height:120px;object-fit:contain;" class="img-fluid">
									<ul class="tags">
										@if($job->category)
											<li><a href="{{ route('jobs.index', ['kategori'=>$job->category->slug]) }}">{{ $job->category->nama }}</a></li>
										@endif
										{{-- <li><a href="{{ route('jobs.index', ['tipe'=>$job->tipe]) }}">{{ $tipe }}</a></li> --}}
									</ul>
								</div>

								<div class="details">
									<div class="title d-flex flex-row justify-content-between">
										<div class="titles">
											<h4 class="mb-1">{{ $job->title }}</h4>
											<h6 class="text-muted mb-2">{{ $job->company?->nama }}</h6>
										</div>
										<ul class="btns">
											{{-- <li><a href="#"><span class="lnr lnr-heart"></span></a></li> --}}
											<li><a href="#apply">Apply</a></li>
										</ul>
									</div>

									<p class="mb-2">
										{{-- ringkasan 1–2 baris dari deskripsi --}}
										{{ \Illuminate\Support\Str::limit(strip_tags($job->deskripsi ?? ''), 180) }}
									</p>

									<h5>{{ $tipe }}</h5>
									<p class="address"><span class="lnr lnr-map"></span> {{ $job->company?->alamat ?: '—' }}</p>
									<p class="address"><span class="lnr lnr-database"></span> {{ $gaji }}</p>
								</div>
							</div>

							{{-- Deskripsi lengkap --}}
							<div class="single-post job-details">
								{{-- <h4 class="single-title">Deskripsi Pekerjaan</h4> --}}
									{!! $job->deskripsi !!}
							</div>

							{{-- (Opsional) Lowongan terkait --}}
							@if($related->isNotEmpty())
								<div class="single-post job-details">
									<h4 class="single-title">Lowongan Terkait</h4>
									@foreach($related as $r)
										@php
											$rlogo = $r->company?->logo ? asset('storage/'.$r->company->logo) : asset('images/company-placeholder.png');
										@endphp
										<div class="d-flex align-items-center mb-3">
											<img src="{{ $rlogo }}" alt="{{ $r->company?->nama }}" style="width:56px;height:56px;object-fit:contain;background:#fff;border:1px solid #eee;" class="me-3">
											<div>
												<a href="{{ route('jobs.show', $r->slug) }}"><strong>{{ $r->title }}</strong></a><br>
												<small class="text-muted">{{ $r->company?->nama }}</small>
											</div>
										</div>
									@endforeach
								</div>
							@endif

							{{-- Apply anchor contoh --}}
							<div id="apply"></div>
						</div>

						{{-- Sidebar kategori --}}
						<div class="col-lg-4 sidebar">
							<div class="single-slidebar">
								<h4>Kategori</h4>
								<ul class="cat-list">
									@forelse($categories as $cat)
										<li>
											<a class="justify-content-between d-flex" href="{{ route('jobs.index', ['kategori'=>$cat->slug]) }}">
												<p>{{ $cat->nama }}</p>
												<span>{{ $cat->jobs_count }}</span>
											</a>
										</li>
									@empty
										<li><span class="text-muted">Tidak ada kategori.</span></li>
									@endforelse
								</ul>
							</div>
						</div>

					</div>
				</div>
			</section>
			<!-- End post Area -->

			{{-- ===== APPLY SECTION ===== --}}
			<section id="apply" class="container mb-5">
				<div class="card">
					<div class="card-header py-2">
						<h5 class="mb-0">Form Apply</h5>
					</div>
					<div class="card-body">
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul class="mb-0">
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif

						<form action="{{ route('lamaran.store') }}" method="POST" enctype="multipart/form-data">
							@csrf
							<input type="hidden" name="job_id" value="{{ $job->id ?? '' }}">

							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">Nama <span class="text-danger">*</span></label>
										<input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">Email <span class="text-danger">*</span></label>
										<input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">Tempat Lahir</label>
										<input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">Tanggal Lahir</label>
										<input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">No. Telepon</label>
										<input type="tel" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx">
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label class="form-label">Status</label>
										<input type="text" name="status" class="form-control" value="{{ old('status') }}" placeholder="contoh: Menikah">
									</div>
								</div>

								<div class="col-12">
									<div class="form-group mb-3">
										<label class="form-label">Alamat</label>
										<textarea name="alamat" class="form-control" rows="3" placeholder="Alamat domisili">{{ old('alamat') }}</textarea>
									</div>
								</div>

								<div class="col-md-12 mb-5">
									<div class="form-group mb-3">
										<label class="form-label">CV (PDF/DOC/DOCX, maks 5MB)</label>
										<input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
									</div>
								</div>
							</div>

							<div class="d-flex gap-2">
								<button type="submit" class="btn btn-primary">Kirim Lamaran</button>
								{{-- <a href="#top" class="btn btn-light">Batal</a> --}}
							</div>
						</form>
					</div>
				</div>
			</section>
			
		
			<!-- start footer Area -->		
			<footer class="footer-area section-gap">
				<div class="container">
					<div class="row">
						<div class="col-lg-12  col-md-12">
							<div class="single-footer-widget">
								<h6>Menu</h6>
								<ul class="footer-nav">
									<li><a href="#">Cari Lowongan</a></li>
									<li><a href="#">Kategori</a></li>
									<li><a href="#">Perusahaan</a></li>
								</ul>
							</div>
						</div>
					</div>

					<div class="row footer-bottom d-flex justify-content-between">
						<p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
							<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="#" target="_blank">Edulink</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
						</p>
						<div class="col-lg-4 col-sm-12 footer-social">
							<a href="#"><i class="fa fa-facebook"></i></a>
							<a href="#"><i class="fa fa-twitter"></i></a>
							<a href="#"><i class="fa fa-dribbble"></i></a>
							<a href="#"><i class="fa fa-behance"></i></a>
						</div>
					</div>
				</div>
			</footer>
			<!-- End footer Area -->	
    @include('sweetalert::alert')


			<script src="{{ asset('asset_landing/js/vendor/jquery-2.2.4.min.js') }}"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
			<script src="{{ asset('asset_landing/js/vendor/bootstrap.min.js') }}"></script>			
			<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
  			<script src="{{ asset('asset_landing/js/easing.min.js') }}"></script>			
			<script src="{{ asset('asset_landing/js/hoverIntent.js') }}"></script>
			<script src="{{ asset('asset_landing/js/superfish.min.js') }}"></script>	
			<script src="{{ asset('asset_landing/js/jquery.ajaxchimp.min.js') }}"></script>
			<script src="{{ asset('asset_landing/js/jquery.magnific-popup.min.js') }}"></script>	
			<script src="{{ asset('asset_landing/js/owl.carousel.min.js') }}"></script>			
			<script src="{{ asset('asset_landing/js/jquery.sticky.js') }}"></script>
			<script src="{{ asset('asset_landing/js/jquery.nice-select.min.js') }}"></script>			
			<script src="{{ asset('asset_landing/js/parallax.min.js') }}"></script>		
			<script src="{{ asset('asset_landing/js/mail-script.js') }}"></script>	
			<script src="{{ asset('asset_landing/js/main.js') }}"></script>	
		</body>
	</html>



