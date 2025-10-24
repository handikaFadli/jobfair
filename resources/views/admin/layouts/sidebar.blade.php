<aside class="left-sidebar" data-sidebarbg="skin6">
		<!-- Sidebar scroll-->
		<div class="scroll-sidebar" data-sidebarbg="skin6">
				<!-- Sidebar navigation-->
				<nav class="sidebar-nav">
						<ul id="sidebarnav">
								<li class="sidebar-item"> 
									<a class="sidebar-link sidebar-link" href="/" aria-expanded="false">
										<i data-feather="home" class="feather-icon"></i>
										<span class="hide-menu">Dashboard</span>
									</a>
								</li>
								<li class="list-divider"></li>
								<li class="nav-small-cap">
									<span class="hide-menu">Main Menu</span>
								</li>
								{{-- <li class="sidebar-item {{ request()->is('admin/klien') ? 'selected' : '' }}"> 
									<a class="sidebar-link has-arrow {{ request()->is('admin/klien') ? 'active' : '' }}" href="javascript:void(0)" aria-expanded="false">
										<i data-feather="users" class="feather-icon"></i>
										<span class="hide-menu">Klien</span>
									</a> 
										<ul aria-expanded="false" class="collapse first-level base-level-line">
												<li class="sidebar-item {{ request()->is('admin/klien/referral') ? 'active' : '' }}">
													<a href="/admin/klien/referral" class="sidebar-link">
														<span class="hide-menu">Referral</span>
													</a>
												</li>
										</ul>
								</li> --}}
								<li class="sidebar-item {{ request()->is('admin/perusahaan*') ? 'selected' : '' }}"> 
									<a class="sidebar-link has-arrow {{ request()->is('admin/perusahaan*') ? 'active' : '' }}" href="javascript:void(0)" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Perusahaan</span>
									</a> 
										<ul aria-expanded="false" class="collapse first-level base-level-line">
												<li class="sidebar-item {{ request()->is('admin/perusahaan*') ? 'active' : '' }}">
													<a href="/admin/perusahaan" class="sidebar-link">
														<span class="hide-menu">Daftar</span>
													</a>
												</li>
												<li class="sidebar-item {{ request()->is('admin/perusahaan/request*') ? 'active' : '' }}">
													<a href="/admin/perusahaan/request" class="sidebar-link">
														<span class="hide-menu">Request</span>
													</a>
												</li>
										</ul>
								</li>
								<li class="sidebar-item {{ request()->is('admin/lowongan*') ? 'selected' : '' }}"> 
									<a class="sidebar-link has-arrow {{ request()->is('admin/lowongan*') ? 'active' : '' }}" href="javascript:void(0)" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Lowongan</span>
									</a> 
										<ul aria-expanded="false" class="collapse first-level base-level-line">
												<li class="sidebar-item {{ request()->is('admin/lowongan*') ? 'active' : '' }}">
													<a href="/admin/lowongan" class="sidebar-link">
														<span class="hide-menu">Daftar</span>
													</a>
												</li>
												<li class="sidebar-item {{ request()->is('admin/lowongan/kategori*') ? 'active' : '' }}">
													<a href="/admin/lowongan/kategori" class="sidebar-link">
														<span class="hide-menu">Kategori</span>
													</a>
												</li>
										</ul>
								</li>
								<li class="sidebar-item {{ request()->is('admin/lamaran*') ? 'selected' : '' }}"> 
									<a class="sidebar-link has-arrow {{ request()->is('admin/lamaran*') ? 'active' : '' }}" href="javascript:void(0)" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Lamaran</span>
									</a> 
										<ul aria-expanded="false" class="collapse first-level base-level-line">
												<li class="sidebar-item {{ request()->is('admin/lamaran*') ? 'active' : '' }}">
													<a href="/admin/lamaran" class="sidebar-link">
														<span class="hide-menu">Daftar</span>
													</a>
												</li>
												<li class="sidebar-item {{ request()->is('admin/lamaran/tahapan*') ? 'active' : '' }}">
													<a href="/admin/lamaran/tahapan" class="sidebar-link">
														<span class="hide-menu">Tahapan</span>
													</a>
												</li>
										</ul>
								</li>
								{{-- <li class="sidebar-item {{ request()->is('admin/perusahaan*') ? 'selected' : '' }}">
									<a class="sidebar-link {{ request()->is('admin/perusahaan*') ? 'active' : '' }}" href="/admin/perusahaan" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Perusahaan</span>
									</a>
								</li> --}}
								<li class="sidebar-item {{ request()->is('admin/kandidat*') ? 'selected' : '' }}">
									<a class="sidebar-link {{ request()->is('admin/kandidat*') ? 'active' : '' }}" href="/admin/kandidat" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Kandidat</span>
									</a>
								</li>
								<li class="sidebar-item {{ request()->is('admin/user*') ? 'selected' : '' }}">
									<a class="sidebar-link {{ request()->is('admin/user*') ? 'active' : '' }}" href="/admin/user" aria-expanded="false">
										<i data-feather="bar-chart" class="feather-icon"></i>
										<span class="hide-menu">Kelola User</span>
									</a>
								</li>
								<li class="list-divider"></li>
								<li class="nav-small-cap"><span class="hide-menu">Extra</span></li>
								<li class="sidebar-item"> 
									
									<form action="{{ route('logout') }}" method="POST">
									@csrf
										<button type="submit" class="sidebar-link sidebar-link" style="border:none; background:none;">
										<i data-feather="log-out" class="feather-icon"></i>
										<span class="hide-menu">Logout</span>
										</button>
								</form>
								</li>
						</ul>
				</nav>
				<!-- End Sidebar navigation -->
		</div>
		<!-- End Sidebar scroll-->
</aside>