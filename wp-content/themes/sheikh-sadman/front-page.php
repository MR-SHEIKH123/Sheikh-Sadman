<?php
/**
 * The front page template — the full portfolio home design.
 *
 * @package Sheikh_Sadman
 */

get_header();

$photo = function_exists( 'sheikh_sadman_profile_photo_url' ) ? sheikh_sadman_profile_photo_url() : get_template_directory_uri() . '/assets/img/sheikh-sadman.jpg';
?>

<main id="main-content">
<section id="hero">
	<div class="dot-grid"></div>
	<div class="hero-glow"></div>
	<div class="hero-glow two"></div>
	<div class="wrap hero-grid">
		<div class="hero-content">
			<div class="hero-avail reveal"><span class="pulse-dot"></span> Available for freelance &middot; Worldwide</div>
			<h1 class="hero-h1 reveal"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
			<div class="typewriter-line reveal">
				<span class="prefix">I'm a </span><span id="typed"></span><span class="caret">|</span>
			</div>
			<p class="hero-bio reveal">I design and build fast, beautiful, pixel-perfect websites using WordPress, Elementor, HTML, CSS &amp; JavaScript — tailored to your brand, goals, and audience. Available for freelance projects worldwide.</p>
			<div class="hero-cta reveal">
				<a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="btn btn-primary">View My Work &rarr;</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-ghost">Let's Talk</a>
			</div>
			<div class="hero-socials reveal">
				<span class="lbl">Find me on</span>
				<?php get_template_part( 'template-parts/social', 'icons' ); ?>
			</div>
		</div>
		<div class="hero-photo-col reveal">
			<div class="photo-stack">
				<div class="photo-frame">
					<div class="photo-inner">
						<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="js-profile-photo">
						<span class="photo-emoji" style="display:none;">&#128104;&#8205;&#128187;</span>
						<span class="photo-label" style="display:none;">Add your photo here</span>
					</div>
					<div class="badge-float b1"><i class="fa-brands fa-wordpress" aria-hidden="true"></i> WordPress</div>
					<div class="badge-float b2"><i class="fa-brands fa-elementor" aria-hidden="true"></i> Elementor</div>
					<div class="badge-float b3"><svg class="badge-svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.004 15.588a.995.995 0 1 0 .002-1.99.995.995 0 0 0-.002 1.99zm-.996-3.705h-.85c-.546 0-.84.41-.84 1.092v2.466h-1.61v-3.558h-.684c-.547 0-.84.41-.84 1.092v2.466h-1.61v-4.874h1.61v.74c.264-.574.626-.74 1.163-.74h1.972v.74c.264-.574.625-.74 1.162-.74h.527v1.316zm-6.786 1.501h-3.359c.088.546.43.858 1.006.858.43 0 .732-.175.83-.487l1.425.4c-.351.848-1.22 1.364-2.255 1.364-1.748 0-2.549-1.355-2.549-2.515 0-1.14.703-2.505 2.45-2.505 1.856 0 2.471 1.384 2.471 2.408 0 .224-.01.37-.02.477zm-1.562-.945c-.04-.42-.342-.81-.889-.81-.508 0-.81.225-.908.81h1.797zM7.508 15.44h1.416l1.767-4.874h-1.62l-.86 2.837-.878-2.837H5.72l1.787 4.874zm-6.6 0H2.51v-3.558h1.524v3.558h1.591v-4.874H2.51v-.302c0-.332.235-.536.606-.536h.918V8.412H2.85c-1.162 0-1.943.712-1.943 1.755v.4H0v1.316h.908v3.558z"/></svg> Fiverr</div>
					<div class="badge-float b4"><i class="fa-brands fa-upwork" aria-hidden="true"></i> Upwork</div>

					<div class="avail-pill"><span class="pulse-dot"></span> Open to hire &middot; Worldwide</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="platforms reveal">
	<span class="avail-lbl">Available on</span>
	<a target="_blank" rel="noopener noreferrer" href="https://www.fiverr.com/sheikhsadman451/" class="plat-badge"><span class="plat-icon fiverr"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.004 15.588a.995.995 0 1 0 .002-1.99.995.995 0 0 0-.002 1.99zm-.996-3.705h-.85c-.546 0-.84.41-.84 1.092v2.466h-1.61v-3.558h-.684c-.547 0-.84.41-.84 1.092v2.466h-1.61v-4.874h1.61v.74c.264-.574.626-.74 1.163-.74h1.972v.74c.264-.574.625-.74 1.162-.74h.527v1.316zm-6.786 1.501h-3.359c.088.546.43.858 1.006.858.43 0 .732-.175.83-.487l1.425.4c-.351.848-1.22 1.364-2.255 1.364-1.748 0-2.549-1.355-2.549-2.515 0-1.14.703-2.505 2.45-2.505 1.856 0 2.471 1.384 2.471 2.408 0 .224-.01.37-.02.477zm-1.562-.945c-.04-.42-.342-.81-.889-.81-.508 0-.81.225-.908.81h1.797zM7.508 15.44h1.416l1.767-4.874h-1.62l-.86 2.837-.878-2.837H5.72l1.787 4.874zm-6.6 0H2.51v-3.558h1.524v3.558h1.591v-4.874H2.51v-.302c0-.332.235-.536.606-.536h.918V8.412H2.85c-1.162 0-1.943.712-1.943 1.755v.4H0v1.316h.908v3.558z"/></svg></span><span class="plat-info"><span class="pn">Fiverr</span><span class="pr"> 5.0 Rating</span></span></a>
	<span class="plat-badge" aria-disabled="true"><span class="plat-icon upwork"><i class="fa-brands fa-upwork" aria-hidden="true"></i></span><span class="plat-info"><span class="pn">Upwork</span><span class="pr"> Top Rated &amp; Verified</span></span></span>
</div>

<section id="stats">
	<div class="stats-strip">
		<div class="stat-cell reveal">
			<div class="stat-num"><span class="count" data-target="30">0</span><span class="suffix">+</span></div>
			<div class="stat-label">Projects Completed</div>
		</div>
		<div class="stat-cell reveal">
			<div class="stat-num"><span class="count" data-target="100">0</span><span class="suffix">%</span></div>
			<div class="stat-label">Client Satisfaction</div>
		</div>
		<div class="stat-cell reveal">
			<div class="stat-num"><span class="count" data-target="2">0</span><span class="suffix">+</span></div>
			<div class="stat-label">Years Experience</div>
		</div>
		<div class="stat-cell reveal">
			<div class="stat-num"><span class="count" data-target="5">0</span><span class="suffix">&#9733;</span></div>
			<div class="stat-label">Average Rating</div>
		</div>
	</div>
</section>

<section id="services" class="section alt">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">What I Do</span>
			<h2 class="sec-title reveal">Services &amp; Expertise</h2>
			<p class="sec-sub reveal">End-to-end web solutions — from concept and design to a fast, polished, fully responsive site your audience will love.</p>
		</div>
		<div class="svc-grid" id="svcGrid">
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div>
				<h3>WordPress Development</h3>
				<p>Custom, scalable WordPress websites built with clean structure, optimized performance, and easy-to-manage content.</p>
			</div>
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg></div>
				<h3>Web Design (UI/UX)</h3>
				<p>Pixel-perfect, brand-aligned page designs with a focus on usability, hierarchy, and smooth, engaging interactions.</p>
			</div>
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg></div>
				<h3>Elementor Pro Builds</h3>
				<p>Advanced Elementor Pro layouts with custom widgets, theme builder templates, and dynamic, reusable design systems.</p>
			</div>
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></div>
				<h3>WooCommerce Stores</h3>
				<p>Complete online stores with product catalogs, secure checkout, payment gateways, and conversion-focused layouts.</p>
			</div>
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
				<h3>Frontend Development</h3>
				<p>Hand-coded HTML, CSS &amp; JavaScript interfaces — fast, accessible, and responsive across every device and screen.</p>
			</div>
			<div class="svc-card reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
				<h3>SEO &amp; Performance</h3>
				<p>Core Web Vitals optimization, page speed tuning, image compression, caching setup &amp; on-page SEO to rank higher and load faster.</p>
			</div>

			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M9 22V12h6v10M8 6h.01M12 6h.01M16 6h.01M8 10h.01M16 10h.01"/></svg></div>
				<h3>Hotel Booking Websites</h3>
				<p>Complete booking-ready sites with room listings, availability calendars, and secure reservations using hotel-booking plugins.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></div>
				<h3>Landing Pages</h3>
				<p>High-converting, campaign-ready landing pages built for speed, clarity, and measurable results.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg></div>
				<h3>Website Migration</h3>
				<p>Safe, zero-downtime migrations between hosts or platforms — with backups, redirects, and SEO preserved.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
				<h3>Bug Fixing &amp; Malware Removal</h3>
				<p>Diagnose and fix broken layouts, plugin conflicts, and errors — plus clean up hacked sites and harden security.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></div>
				<h3>Custom Plugin Setup</h3>
				<p>Install, configure, and fine-tune any WordPress plugin you need — forms, bookings, memberships, and more.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg></div>
				<h3>Email &amp; Newsletter Setup</h3>
				<p>Mailchimp / Brevo integration, automated flows, and branded newsletter templates to grow your audience.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
				<h3>Website Maintenance</h3>
				<p>Ongoing updates, backups, uptime monitoring, and security hardening to keep your site healthy and running smoothly.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
				<h3>Speed Optimization</h3>
				<p>Caching, lazy-loading, asset minification, and CDN setup to cut load times and boost Core Web Vitals scores.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg></div>
				<h3>API Integration</h3>
				<p>Connect your site to third-party services — payments, CRMs, maps, and REST APIs — for automated, connected workflows.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
				<h3>Responsive Design</h3>
				<p>Mobile-first layouts that look flawless and function perfectly on phones, tablets, laptops, and large screens alike.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="12" width="3" height="6"/><rect x="12" y="8" width="3" height="10"/><rect x="17" y="4" width="3" height="14"/></svg></div>
				<h3>Analytics &amp; Tracking Setup</h3>
				<p>GA4, Search Console, and conversion/event tracking wired into your site so you can measure traffic, leads, and user behavior accurately.</p>
			</div>
			<div class="svc-card svc-extra reveal">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></div>
				<h3>Tag Manager &amp; Pixel Setup</h3>
				<p>Google Tag Manager, Meta Pixel, and marketing tags installed and configured for retargeting, ad tracking, and clean data collection.</p>
			</div>
		</div>

		<div class="svc-more-wrap reveal">
			<button type="button" class="btn btn-ghost" id="svcMoreBtn" data-more="View More +" data-less="View Less -">View More +</button>
		</div>
	</div>
</section>

<section id="why-choose-me" class="section" aria-labelledby="why-choose-me-heading">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">Why Me</span>
			<h2 id="why-choose-me-heading" class="sec-title reveal">Why Work With Me?</h2>
			<p class="sec-sub reveal">Not just another WordPress freelancer. Here's what sets my work apart.</p>
		</div>
		<div class="svc-grid why-grid" role="list">
			<article class="svc-card reveal" role="listitem" aria-label="Value proposition: Speed-First Architecture">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
				<h3>Speed-First Architecture</h3>
				<p>I optimize Core Web Vitals from day one — not as an afterthought. Clean loading hierarchies, deferred scripts, and image optimization built into every build, not bolted on.</p>
			</article>
			<article class="svc-card reveal" role="listitem" aria-label="Value proposition: Conversion-Oriented Design">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></div>
				<h3>Conversion-Oriented Design</h3>
				<p>Every layout decision is made to turn visitors into paying clients. CTA placement, hierarchy, and trust signals are engineered, not decorated.</p>
			</article>
			<article class="svc-card reveal" role="listitem" aria-label="Value proposition: Pixel-Perfect Precision">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="22" y1="12" x2="18" y2="12"/><line x1="6" y1="12" x2="2" y2="12"/><line x1="12" y1="6" x2="12" y2="2"/><line x1="12" y1="22" x2="12" y2="18"/></svg></div>
				<h3>Pixel-Perfect Precision</h3>
				<p>Hand-coded CSS overrides ensure zero "generic Elementor look." What you see in the mockup is exactly what goes live — down to the last shadow and radius.</p>
			</article>
			<article class="svc-card reveal" role="listitem" aria-label="Value proposition: Scalable and Secure">
				<div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
				<h3>Scalable &amp; Secure</h3>
				<p>Clean code structure, proper hook usage, and zero plugin bloat means your site grows with your business without becoming a maintenance nightmare.</p>
			</article>
		</div>
	</div>
</section>

<section id="process" class="section">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">How I Work</span>
			<h2 class="sec-title reveal">My Process</h2>
			<p class="sec-sub reveal">A clear, proven workflow that keeps projects on track and delivers results you can count on.</p>
		</div>
<div class="process-grid reveal">
			<div class="proc-step reveal"><div class="proc-num">01</div><h4>Discover</h4><p>We discuss your brand, goals, and audience to define exactly what success looks like.</p></div>
			<div class="proc-step reveal"><div class="proc-num">02</div><h4>Design</h4><p>I craft a clean, on-brand layout with a focus on usability and visual impact.</p></div>
			<div class="proc-step reveal"><div class="proc-num">03</div><h4>Build</h4><p>I develop the site with clean code, fast performance, and full responsiveness.</p></div>
			<div class="proc-step reveal"><div class="proc-num">04</div><h4>Launch</h4><p>I test, optimize, and deploy — then support you as your site goes live.</p></div>
		</div>
	</div>
</section>

<section id="projects" class="section alt">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">Selected Work</span>
			<h2 class="sec-title reveal">Featured Projects</h2>
			<p class="sec-sub reveal">A selection of recent websites and stores I've designed and developed for clients worldwide.</p>
		</div>
		<div class="filter-bar reveal">
			<button class="filter-btn active" data-filter="all">All</button>
			<button class="filter-btn" data-filter="wordpress">WordPress</button>
			<button class="filter-btn" data-filter="ecommerce">E-Commerce</button>
			<button class="filter-btn" data-filter="html-css">HTML/CSS</button>
			<button class="filter-btn" data-filter="landing-page">Landing Page</button>
			<button class="filter-btn" data-filter="hotel">Hotel Booking</button>
		</div>
		<div class="proj-grid" id="homeProjGrid">
			<?php
			$home_projects = new WP_Query(
				array(
					'post_type'      => 'project',
					'posts_per_page' => 4,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
					'meta_query'     => array(
						array(
							'key'   => '_ss_featured',
							'value' => '1',
						),
					),
				)
			);

			if ( ! $home_projects->have_posts() ) {
				$home_projects = new WP_Query(
					array(
						'post_type'      => 'project',
						'posts_per_page' => 4,
						'orderby'        => 'menu_order date',
						'order'          => 'ASC',
					)
				);
			}

			if ( $home_projects->have_posts() ) :
				while ( $home_projects->have_posts() ) :
					$home_projects->the_post();
					sheikh_sadman_render_project_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="proj-card reveal" data-category="wordpress">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">projectone.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">WordPress</span><span class="proj-emoji">&#127760;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Bloom Wellness Studio</h3><div class="proj-stack">WordPress &middot; Elementor Pro &middot; WooCommerce</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="ecommerce">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">shoptwo.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">E-Commerce</span><span class="proj-emoji">&#128722;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Urban Boutique Store</h3><div class="proj-stack">WooCommerce &middot; Custom Theme &middot; PHP</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="html-css landing-page">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">travelco.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">HTML/CSS</span><span class="proj-emoji">&#9992;&#65039;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>TravelCo Website</h3><div class="proj-stack">HTML &middot; CSS &middot; JavaScript &middot; PHP</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="wordpress">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">projectfour.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">WordPress</span><span class="proj-emoji">&#128188;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Apex Consulting Agency</h3><div class="proj-stack">WordPress &middot; Elementor &middot; ACF Pro</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<?php
			endif;
			?>
		</div>
		<div class="center" style="margin-top:44px;">
			<a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="btn btn-ghost reveal">View All Projects &rarr;</a>
		</div>
	</div>
</section>

<section id="skills" class="section">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">My Toolkit</span>
			<h2 class="sec-title reveal">Skills &amp; Technologies</h2>
			<p class="sec-sub reveal">The tools and technologies I use every day to design, build, and ship high-quality websites.</p>
		</div>
		<div class="skills-grid">
			<div class="skills-col reveal">
				<h3>Technical Skills</h3>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">WordPress</span><span class="skill-pct" data-target="95">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="95"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">Elementor Pro</span><span class="skill-pct" data-target="90">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="90"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">HTML &amp; CSS</span><span class="skill-pct" data-target="85">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="85"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">JavaScript</span><span class="skill-pct" data-target="70">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="70"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">PHP</span><span class="skill-pct" data-target="60">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="60"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">Git / GitHub</span><span class="skill-pct" data-target="65">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="65"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">WooCommerce</span><span class="skill-pct" data-target="80">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="80"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">ACF Pro</span><span class="skill-pct" data-target="75">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="75"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">Speed Optimization</span><span class="skill-pct" data-target="80">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="80"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">Responsive Design</span><span class="skill-pct" data-target="90">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="90"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">Tailwind / SCSS</span><span class="skill-pct" data-target="70">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="70"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">SEO (Yoast/RankMath)</span><span class="skill-pct" data-target="80">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="80"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">cPanel / Hosting</span><span class="skill-pct" data-target="75">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="75"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">MySQL</span><span class="skill-pct" data-target="45">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="45"></div></div></div>
				<div class="skill-item skill-extra"><div class="skill-top"><span class="skill-name">WP Rocket / Caching</span><span class="skill-pct" data-target="80">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="80"></div></div></div>
			</div>
			<div class="skills-col reveal">
				<h3>Languages Spoken</h3>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">Bengali</span><span class="skill-pct" data-target="100">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="100"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">English</span><span class="skill-pct" data-target="95">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="95"></div></div></div>
				<div class="skill-item"><div class="skill-top"><span class="skill-name">Spanish</span><span class="skill-pct" data-target="40">0%</span></div><div class="skill-track"><div class="skill-fill" data-width="40"></div></div></div>
			</div>
		</div>
		<div class="skills-more-wrap reveal">
			<button type="button" class="btn btn-ghost" id="skillMoreBtn" data-more="View More Skills +" data-less="View Less Skills -">View More Skills +</button>
		</div>
		<div class="tech-pills-wrap reveal">
			<h3>Tech Stack</h3>
			<div class="tech-pills">
				<span class="pill">WordPress</span><span class="pill">Elementor Pro</span><span class="pill">WooCommerce</span>
				<span class="pill">Hotel Booking</span><span class="pill">HTML5</span><span class="pill">CSS3</span>
				<span class="pill">JavaScript</span><span class="pill">PHP</span><span class="pill">ACF Pro</span>
				<span class="pill">WP Rocket</span><span class="pill">Yoast SEO</span><span class="pill">Gravity Forms</span>
				<span class="pill">Git</span><span class="pill">cPanel</span><span class="pill">Node.js</span>
			</div>
		</div>
	</div>
</section>

<section id="testimonials" class="section alt">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">Client Feedback</span>
			<h2 class="sec-title reveal">What Clients Say</h2>
			<p class="sec-sub reveal">Feedback from clients on Fiverr, Upwork, and direct projects around the world.</p>
		</div>
		<?php
		ob_start();


		$home_testis = new WP_Query(
			array(
				'post_type'      => 'testimonial',
				'posts_per_page' => 12,
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			)
		);

		if ( $home_testis->have_posts() ) :
			while ( $home_testis->have_posts() ) :
				$home_testis->the_post();
				sheikh_sadman_render_testimonial_card( get_the_ID() );
			endwhile;
			wp_reset_postdata();
		else :
			$img = get_template_directory_uri() . '/assets/img/';
			?>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">Our old Shopify store was slow and clunky, so Sheikh rebuilt the whole thing on WooCommerce. Checkout is faster, sales are up, and he handled every detail without me chasing him. Easily the smoothest project I've run.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-james-carter.webp' ); ?>" alt="James Carter" loading="lazy"></div><div class="testi-who"><div class="n">James Carter</div><div class="src">Store Owner &middot; via Upwork</div></div></div></div>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">I needed a campaign landing page in five days and Sheikh delivered a stunning, conversion-focused design in four. The copy layout, the animations, the mobile version — all pixel perfect. Our sign-up rate jumped noticeably.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-sophia-bennett.webp' ); ?>" alt="Sophia Bennett" loading="lazy"></div><div class="testi-who"><div class="n">Sophia Bennett</div><div class="src">Marketing Director &middot; via Fiverr</div></div></div></div>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">As a first-time founder I barely knew what I wanted, but Sheikh patiently guided me through the whole build. He turned my rough notes into a clean, professional WordPress site that actually looks like a funded startup. Worth every penny.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-daniel-rivera.webp' ); ?>" alt="Daniel Rivera" loading="lazy"></div><div class="testi-who"><div class="n">Daniel Rivera</div><div class="src">Startup Co-Founder &middot; direct project</div></div></div></div>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">My boutique's website finally feels like my brand. Sheikh redesigned everything in Elementor, matched my colours perfectly, and set it up so I can update products myself. He replied fast and never made me feel like a silly question.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-aisha-rahman.webp' ); ?>" alt="Aisha Rahman" loading="lazy"></div><div class="testi-who"><div class="n">Aisha Rahman</div><div class="src">Boutique Owner &middot; via Fiverr</div></div></div></div>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">We run a small hotel and needed online booking that just works. Sheikh set up the reservation system, room listings, and availability calendar flawlessly. Guests book directly now and we've cut our commission fees. Brilliant work.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-marco-rossi.webp' ); ?>" alt="Marco Rossi" loading="lazy"></div><div class="testi-who"><div class="n">Marco Rossi</div><div class="src">Hotel Owner &middot; direct project</div></div></div></div>
			<div class="testi-card"><div class="quote-mark">&ldquo;</div><div class="testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-text">Our agency outsourced a slow client site to Sheikh for speed optimization and migration. He got the Core Web Vitals into the green, moved everything without a second of downtime, and documented it all. We now send him our overflow work regularly.</p><div class="testi-foot"><div class="testi-avatar"><img src="<?php echo esc_url( $img . 'client-lena-fischer.webp' ); ?>" alt="Lena Fischer" loading="lazy"></div><div class="testi-who"><div class="n">Lena Fischer</div><div class="src">Agency Lead &middot; via Upwork</div></div></div></div>
			<?php
		endif;

		$testi_cards = ob_get_clean();
		?>
		<div class="testi-slider reveal" id="testiSlider">
			<button type="button" class="testi-nav prev" id="testiPrev" aria-label="<?php esc_attr_e( 'Previous testimonials', 'sheikh-sadman' ); ?>">&lsaquo;</button>
			<div class="testi-viewport">
				<div class="testi-track" id="testiTrack">
					<?php
					echo $testi_cards; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Rendered by the escaped card helper or trusted theme markup.
					?>
				</div>
			</div>
			<button type="button" class="testi-nav next" id="testiNext" aria-label="<?php esc_attr_e( 'Next testimonials', 'sheikh-sadman' ); ?>">&rsaquo;</button>
			<div class="testi-dots" id="testiDots" aria-hidden="true"></div>
		</div>

	</div>
</section>


<section id="cta">
	<div class="cta-rings"><div class="ring r1"></div><div class="ring r2"></div><div class="ring r3"></div></div>
	<div class="wrap cta-inner">
		<h2 class="reveal">Let's build something <span class="g">great together</span></h2>
		<p class="reveal">Have a project in mind? I'm available for freelance work worldwide. Let's turn your idea into a fast, beautiful website.</p>
		<div class="cta-btns reveal">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Start a Project &rarr;</a>
			<a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="btn btn-ghost">See My Work</a>
		</div>
	</div>
</section>
</main>

<?php get_footer(); ?>
