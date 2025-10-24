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
		<title>Job Listing</title>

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
					<div class="row fullscreen d-flex align-items-center justify-content-center">
						<div class="banner-content col-lg-12">
							<h1 class="text-white">
								Temukan pekerjaan sesuai minatmu
							</h1>	
							{{-- <form action="search.html" class="serach-form-area">
								<div class="row justify-content-center form-wrap">
									<div class="col-lg-4 form-cols">
										<input type="text" class="form-control" name="search" placeholder="what are you looging for?">
									</div>
									<div class="col-lg-3 form-cols">
										<div class="default-select" id="default-selects"">
											<select>
												<option value="1">Select area</option>
												<option value="2">Dhaka</option>
												<option value="3">Rajshahi</option>
												<option value="4">Barishal</option>
												<option value="5">Noakhali</option>
											</select>
										</div>
									</div>
									<div class="col-lg-3 form-cols">
										<div class="default-select" id="default-selects2">
											<select>
												<option value="1">All Category</option>
												<option value="2">Medical</option>
												<option value="3">Technology</option>
												<option value="4">Goverment</option>
												<option value="5">Development</option>
											</select>
										</div>										
									</div>
									<div class="col-lg-2 form-cols">
									    <button type="button" class="btn btn-info">
									      <span class="lnr lnr-magnifier"></span> Search
									    </button>
									</div>								
								</div>
							</form>	
							<p class="text-white"> <span>Search by tags:</span> Tecnology, Business, Consulting, IT Company, Design, Development</p> --}}
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<!-- Start features Area -->
			<section class="features-area">
				<div class="container">
					<div class="row">
						<div class="col-lg-3 col-md-6">
							<div class="single-feature">
								<h4>Pencarian</h4>
								<p>
									Filter berdasarkan posisi, dan tipe kerja.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="single-feature">
								<h4>Lamaran</h4>
								<p>
									Unggah CV sekali, lamar ke banyak lowongan.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="single-feature">
								<h4>Security</h4>
								<p>
									Data terenkripsi & hanya dibagikan ke perusahaan yang kamu lamar.
								</p>
							</div>
						</div>
						<div class="col-lg-3 col-md-6">
							<div class="single-feature">
								<h4>Notifikasi</h4>
								<p>
									Dapatkan pemberitahuan tentang lowongan baru dan status lamaranmu.
								</p>
							</div>
						</div>																		
					</div>
				</div>	
			</section>
			<!-- End features Area -->
			
			<!-- Start popular-post Area -->
			{{-- <section class="popular-post-area pt-100">
				<div class="container">
					<div class="row align-items-center">
						<div class="active-popular-post-carusel">
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img class="img-fluid" src="img/p1.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>	
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img src="img/p2.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img src="img/p1.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>	
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img src="img/p2.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>	
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img src="img/p1.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>	
							<div class="single-popular-post d-flex flex-row">
								<div class="thumb">
									<img src="img/p2.png" alt="">
									<a class="btns text-uppercase" href="#">view job post</a>
								</div>
								<div class="details">
									<a href="#"><h4>Creative Designer</h4></a>
									<h6>Los Angeles</h6>
									<p>
										Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temporinc ididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis.
									</p>
								</div>
							</div>																																							
						</div>
					</div>
				</div>	
			</section> --}}
			<!-- End popular-post Area -->
			
			<!-- Start feature-cat Area -->
			{{-- <section class="feature-cat-area pt-100" id="category">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="menu-content pb-60 col-lg-10">
							<div class="title text-center">
								<h1 class="mb-10">Featured Job Categories</h1>
								<p>Who are in extremely love with eco friendly system.</p>
							</div>
						</div>
					</div>						
					<div class="row">
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o1.png" alt="">
								</a>
								<p>Accounting</p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o2.png" alt="">
								</a>
								<p>Development</p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o3.png" alt="">
								</a>
								<p>Technology</p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o4.png" alt="">
								</a>
								<p>Media & News</p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o5.png" alt="">
								</a>
								<p>Medical</p>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6">
							<div class="single-fcat">
								<a href="category.html">
									<img src="img/o6.png" alt="">
								</a>
								<p>Goverment</p>
							</div>			
						</div>																											
					</div>
				</div>	
			</section> --}}
			<!-- End feature-cat Area -->
			
			<!-- Start post Area -->
			<section class="post-area section-gap">
				<div class="container">
					<div class="row justify-content-center d-flex">
						<div class="col-lg-8 post-list">

							{{-- Filter cepat (Recent / tipe pekerjaan) --}}
							<ul class="cat-list">
								<li><a href="{{ route('jobs.index') }}">Recent</a></li>
								<li><a href="{{ route('jobs.index', ['tipe'=>'full_time']) }}">Full Time</a></li>
								<li><a href="{{ route('jobs.index', ['tipe'=>'internship']) }}">Intern</a></li>
								<li><a href="{{ route('jobs.index', ['tipe'=>'part_time']) }}">Part Time</a></li>
								{{-- <li>
									<form action="{{ route('jobs.index') }}" method="GET" class="d-inline">
										<input type="text" name="q" class="form-control form-control-sm d-inline-block" style="width:200px" placeholder="Cari judul / deskripsi" value="{{ request('q') }}">
									</form>
								</li> --}}
							</ul>

							@forelse($jobs as $job)
								@php
									$logo = $job->company?->logo ? asset('storage/'.$job->company->logo) : asset('images/company-placeholder.png');
									$excerpt = \Illuminate\Support\Str::limit(strip_tags($job->deskripsi ?? ''), 140);
									$gaji = '—';
									if ($job->tampilkan_gaji && ($job->min_gaji || $job->max_gaji)) {
										$gaji = ($job->min_gaji ? number_format($job->min_gaji,0,',','.') : '—') .
														' - ' .
														($job->max_gaji ? number_format($job->max_gaji,0,',','.') : '—');
										$gaji .= ' / ' . str_replace('_',' ', $job->periode_gaji);
									}
								@endphp

								<div class="single-post d-flex flex-row">
									<div class="thumb">
										<img src="{{ $logo }}" alt="{{ $job->company?->nama }}" style="width:100px;height:100px;object-fit:contain;">
										<ul class="tags">
											@if($job->category)
												<li><a href="{{ route('jobs.index', ['kategori'=>$job->category->slug]) }}">{{ $job->category->nama }}</a></li>
											@endif
										</ul>
									</div>

									<div class="details">
										<div class="title d-flex flex-row justify-content-between">
											<div class="titles">
												<a href="{{ route('jobs.show', $job->slug) }}"><h4>{{ $job->title }}</h4></a>
												<h6>{{ $job->company?->nama ?: 'Perusahaan' }}</h6>
											</div>
											<ul class="btns">
												{{-- contoh wishlist/like --}}
												{{-- <li><a href="#"><span class="lnr lnr-heart"></span></a></li> --}}
												<li><a href="{{ route('jobs.show', $job->slug) }}">Apply</a></li>
											</ul>
										</div>

										<p>{{ $excerpt }}</p>

										<h5>Jenis Pekerjaan: {{ \Illuminate\Support\Str::headline(str_replace('_',' ',$job->tipe)) }}</h5>
										<p class="address"><span class="lnr lnr-map"></span> {{ $job->company?->alamat ?: '—' }}</p>
										<p class="address"><span class="lnr lnr-database"></span> {{ $gaji }}</p>
									</div>
								</div>
							@empty
								<p class="text-muted">Belum ada lowongan.</p>
							@endforelse

							{{-- Pagination / Load more --}}
							@if($jobs->hasPages())
								<div class="d-flex justify-content-center">
									{{ $jobs->links() }}
								</div>
							@endif

							@if($jobs->hasMorePages())
								<a class="text-uppercase loadmore-btn mx-auto d-block"
									href="{{ $jobs->nextPageUrl() }}">Load More job Posts</a>
							@endif

						</div>

						<div class="col-lg-4 sidebar">
							<div class="single-slidebar">
								<h4>Kategori</h4>
								<ul class="cat-list">
									@forelse($categories as $cat)
										<li>
											<a class="justify-content-between d-flex"
												href="{{ route('jobs.index', ['kategori'=>$cat->slug]) }}">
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



