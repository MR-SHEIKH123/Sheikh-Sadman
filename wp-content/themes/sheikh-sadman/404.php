<?php
/**
 * The template for displaying 404 (Not Found) pages.
 *
 * This template is intentionally a standalone, full-viewport document. It does
 * NOT call get_header() / get_footer() so its "4-[S]-4" hero, scoped styles and
 * matrix canvas stay isolated. wp_head() / wp_footer() are still printed so
 * WordPress core, the theme stylesheet + main.js (custom cursor) and plugins
 * keep working exactly as on the rest of the site.
 *
 * @package Sheikh_Sadman
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ss_icon = get_template_directory_uri() . '/assets/img/ss-icon-transparent.svg';

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex, follow">

	<?php wp_head(); ?>

	<style>
	body.ss-404-body {
		min-height: 100vh;
		background: var(--deep);
		color: var(--t2);
		overflow-x: hidden;

	}

	.ss-404 {
		position: relative;
		z-index: 1;
		min-height: 100vh;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		padding: 56px 24px;
		overflow: hidden;
		text-align: center;
	}
	.ss-404 .dot-grid {
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(0, 207, 255, 0.12) 1px, transparent 1px);
		background-size: 28px 28px;
		opacity: 0.35;
		pointer-events: none;
		z-index: 0;
	}
	.ss-404 .hero-glow {
		position: absolute;
		top: -140px;
		left: -120px;
		width: 700px;
		height: 700px;
		background: radial-gradient(circle, rgba(0, 207, 255, 0.055) 0%, transparent 60%);
		pointer-events: none;
		z-index: 0;
	}
	.ss-404 .hero-glow.two {
		top: auto;
		left: auto;
		bottom: -180px;
		right: -140px;
		background: radial-gradient(circle, rgba(108, 99, 255, 0.05) 0%, transparent 60%);
	}

	.ss-404-canvas {
		position: fixed;
		inset: 0;
		width: 100%;
		height: 100%;
		z-index: 0;
		opacity: 0.5;
		pointer-events: none;
	}

	.ss-404-inner {
		position: relative;
		z-index: 2;
		width: 100%;
		max-width: 900px;
		margin: auto;
	}


	.ss-404-cluster {
		display: flex;
		align-items: center;
		justify-content: center;
		gap: 12px;
		margin-bottom: 34px;
	}
	.ss-404-digit {
		font-family: 'Space Grotesk', sans-serif;
		font-weight: 700;
		font-size: clamp(90px, 22vw, 210px);
		line-height: 0.9;
		letter-spacing: -0.03em;
		color: var(--t1);
		position: relative;
		text-shadow: 0 0 24px rgba(0, 207, 255, 0.25);
		animation: ss404-glitch 3.6s infinite steps(1);
	}
	.ss-404-digit::before,
	.ss-404-digit::after {
		content: attr(data-char);
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		overflow: hidden;
	}
	.ss-404-digit::before {
		color: var(--cyan);
		z-index: -1;
		animation: ss404-glitch-a 2.4s infinite linear alternate;
	}
	.ss-404-digit::after {
		color: var(--purple);
		z-index: -2;
		animation: ss404-glitch-b 3.1s infinite linear alternate;
	}

	.ss-404-mark {
		position: relative;
		width: clamp(88px, 20vw, 168px);
		height: clamp(88px, 20vw, 168px);
		display: flex;
		align-items: center;
		justify-content: center;
		flex: 0 0 auto;
	}
	.ss-404-mark img {
		width: 60%;
		height: 60%;
		position: relative;
		z-index: 2;
		display: block;
		filter: drop-shadow(0 0 12px rgba(0, 207, 255, 0.55));
	}
	.ss-404-ring {
		position: absolute;
		inset: 0;
		border: 2px solid rgba(0, 207, 255, 0.4);
		border-radius: 50%;
	}
	.ss-404-ring.r1 { animation: ss404-pulse 2.6s ease-out infinite; }
	.ss-404-ring.r2 { animation: ss404-pulse 2.6s ease-out infinite 1.3s; }

	.ss-404-title {
		font-family: 'Space Grotesk', sans-serif;
		font-weight: 700;
		font-size: clamp(30px, 6vw, 56px);
		letter-spacing: -0.03em;
		line-height: 1.1;
		color: var(--t1);
		margin: 0 0 14px;
		position: relative;
	}
	.ss-404-title::before,
	.ss-404-title::after {
		content: attr(data-text);
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		clip-path: inset(0 0 0 0);
	}
	.ss-404-title::before {
		color: var(--cyan);
		animation: ss404-title-a 3s infinite linear alternate;
	}
	.ss-404-title::after {
		color: var(--purple);
		animation: ss404-title-b 2.2s infinite linear alternate;
	}
	.ss-404-sub {
		font-family: 'Inter', sans-serif;
		font-size: clamp(15px, 2.4vw, 17px);
		color: var(--t2);
		line-height: 1.75;
		max-width: 520px;
		margin: 0 auto 38px;
	}

	.ss-404-actions {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		justify-content: center;
		gap: 16px;
	}
	.ss-404-btn {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		font-family: 'Inter', sans-serif;
		font-weight: 600;
		font-size: 14.5px;
		padding: 12px 24px;
		border-radius: 8px;
		border: 1px solid transparent;
		transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
		text-decoration: none;
	}
	.ss-404-btn.primary {
		background: var(--cyan);
		color: var(--deep);
		box-shadow: 0 6px 24px rgba(0, 207, 255, 0.22);
	}
	.ss-404-btn.primary:hover {
		transform: translateY(-2px);
		box-shadow: 0 10px 32px rgba(0, 207, 255, 0.36);
	}
	.ss-404-btn.ghost {
		background: transparent;
		color: var(--t1);
		border-color: var(--bdr);
	}
	.ss-404-btn.ghost:hover {
		border-color: var(--cyan);
		color: var(--cyan);
		transform: translateY(-2px);
	}

	.ss-404-copy {
		position: absolute;
		left: 50%;
		bottom: 24px;
		transform: translateX(-50%);
		z-index: 2;
		margin: 0;
		font-family: 'Inter', sans-serif;
		font-size: 12.5px;
		font-weight: 400;
		letter-spacing: 0.08em;
		white-space: nowrap;
		text-align: center;
		color: var(--t2);
		opacity: 0.55;
		pointer-events: none;
	}




	@keyframes ss404-pulse {
		0%   { transform: scale(0.7); opacity: 0.9; }
		100% { transform: scale(1.5); opacity: 0; }
	}
	@keyframes ss404-glitch {
		0%, 92%, 100% { transform: translate(0, 0); }
		93% { transform: translate(-3px, 1px); }
		95% { transform: translate(2px, -2px); }
		97% { transform: translate(-2px, 2px); }
	}
	@keyframes ss404-glitch-a {
		0%   { transform: translate(0, 0); }
		50%  { transform: translate(-3px, -1px); }
		100% { transform: translate(2px, 1px); }
	}
	@keyframes ss404-glitch-b {
		0%   { transform: translate(0, 0); }
		50%  { transform: translate(3px, 1px); }
		100% { transform: translate(-2px, -1px); }
	}
	@keyframes ss404-title-a {
		0%   { transform: translate(0, 0); clip-path: inset(0 0 85% 0); }
		50%  { transform: translate(-2px, 0); clip-path: inset(40% 0 40% 0); }
		100% { transform: translate(1px, 0); clip-path: inset(80% 0 5% 0); }
	}
	@keyframes ss404-title-b {
		0%   { transform: translate(0, 0); clip-path: inset(70% 0 10% 0); }
		50%  { transform: translate(2px, 0); clip-path: inset(30% 0 45% 0); }
		100% { transform: translate(-1px, 0); clip-path: inset(5% 0 80% 0); }
	}

	@media (min-width: 481px) {
		html, body.ss-404-body {
			height: 100vh;
			overflow: hidden;
		}
		.ss-404 {
			height: 100vh;
			min-height: 100vh;
		}
	}

	@media (max-width: 768px) {
		.ss-404 { padding: 48px 20px; }
		.ss-404-cluster { gap: 6px; }
	}
	@media (max-width: 480px) {
		.ss-404 { padding: 44px 18px 72px; }

		.ss-404-cluster {
			gap: 6px;
			margin-bottom: 22px;
		}
		.ss-404-digit {
			font-size: clamp(62px, 21vw, 120px);
		}

		.ss-404-mark {
			width: 76px;
			height: 76px;
			border-radius: 50%;
			background: radial-gradient(circle at 50% 45%,
				rgba(0, 207, 255, 0.16) 0%,
				rgba(0, 207, 255, 0.06) 45%,
				transparent 72%);
			box-shadow: 0 0 26px rgba(0, 207, 255, 0.22);
		}
		.ss-404-mark img {
			width: 44px;
			height: 44px;
			min-width: 44px;
			min-height: 44px;
		}

		.ss-404-title {
			line-height: 1.15;
			margin-bottom: 10px;
		}
		.ss-404-sub {
			line-height: 1.6;
			margin-bottom: 26px;
		}

		.ss-404-actions {
			flex-direction: column;
			align-items: center;
			gap: 14px;
		}
		.ss-404-btn {
			width: 100%;
			max-width: 300px;
			justify-content: center;
			text-align: center;
			padding: 11px 20px;
			font-size: 14px;
		}

		.ss-404 { flex-wrap: wrap; }
		.ss-404-copy {
			position: static;
			transform: none;
			width: 100%;
			margin: 30px auto 0;
			white-space: normal;
			text-align: center;
		}
	}



	@media (max-width: 360px) {
		.ss-404 { padding: 36px 14px 64px; }
		.ss-404-cluster { gap: 4px; }
		.ss-404-digit { font-size: clamp(52px, 20vw, 96px); }
		.ss-404-mark { width: 64px; height: 64px; }
		.ss-404-mark img { width: 38px; height: 38px; min-width: 38px; min-height: 38px; }
		.ss-404-btn { max-width: 260px; }
	}


	@media (prefers-reduced-motion: reduce) {
		.ss-404-digit,
		.ss-404-digit::before,
		.ss-404-digit::after,
		.ss-404-title::before,
		.ss-404-title::after,
		.ss-404-ring {
			animation: none !important;
		}
		.ss-404-digit::before,
		.ss-404-digit::after { display: none; }
		.ss-404-canvas { display: none; }
	}
	</style>
</head>

<body <?php body_class( 'ss-404-body' ); ?>>
<?php wp_body_open(); ?>

<?php // Same custom cursor as the rest of the site (animated by main.js). ?>
<div id="cursor-ring"></div>
<div id="cursor-dot"></div>

<canvas id="ss-matrix" class="ss-404-canvas" aria-hidden="true"></canvas>

<main class="ss-404" role="main">
	<div class="dot-grid"></div>
	<div class="hero-glow"></div>
	<div class="hero-glow two"></div>

	<div class="ss-404-inner">

		<div class="ss-404-cluster">
			<span class="ss-404-digit" data-char="4" aria-hidden="true">4</span>
			<span class="ss-404-mark">
				<span class="ss-404-ring r1"></span>
				<span class="ss-404-ring r2"></span>
				<img src="<?php echo esc_url( $ss_icon ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="168" height="168">
			</span>
			<span class="ss-404-digit" data-char="4" aria-hidden="true">4</span>
		</div>

		<h1 class="ss-404-title" data-text="<?php esc_attr_e( 'Signal Lost', 'sheikh-sadman' ); ?>"><?php esc_html_e( 'Signal Lost', 'sheikh-sadman' ); ?></h1>
		<p class="ss-404-sub"><?php esc_html_e( 'The page you are looking for does not exist or has been moved. Check the address, or jump back to safe ground.', 'sheikh-sadman' ); ?></p>

		<div class="ss-404-actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ss-404-btn primary"><?php esc_html_e( 'Return Home', 'sheikh-sadman' ); ?> &rarr;</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="ss-404-btn ghost"><?php esc_html_e( 'Contact Me', 'sheikh-sadman' ); ?></a>
		</div>

	</div>

	<p class="ss-404-copy">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'sheikh-sadman' ); ?></p>
</main>


<script>
(function () {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
	if (reduce && reduce.matches) {
		return;
	}

	var canvas = document.getElementById('ss-matrix');
	if (!canvas || !canvas.getContext) { return; }
	var ctx = canvas.getContext('2d');

	var chars = '10'.split('');
	var fontSize = 16;
	var columns = 0;
	var drops = [];
	var stars = [];
	var w = 0, h = 0;
	var raf = null;

	function resize() {
		w = canvas.width = window.innerWidth;
		h = canvas.height = window.innerHeight;
		columns = Math.floor(w / fontSize);
		drops = [];
		for (var i = 0; i < columns; i++) {
			drops[i] = Math.random() * -50;
		}
		stars = [];
		var count = Math.min(90, Math.floor((w * h) / 22000));
		for (var s = 0; s < count; s++) {
			stars.push({
				x: Math.random() * w,
				y: Math.random() * h,
				r: Math.random() * 1.4 + 0.3,
				a: Math.random() * 0.5 + 0.2,
				v: Math.random() * 0.4 + 0.1
			});
		}
	}

	function draw() {
		ctx.fillStyle = 'rgba(6, 13, 27, 0.08)';
		ctx.fillRect(0, 0, w, h);

		for (var s = 0; s < stars.length; s++) {
			var st = stars[s];
			ctx.beginPath();
			ctx.fillStyle = 'rgba(143, 168, 199, ' + st.a + ')';
			ctx.arc(st.x, st.y, st.r, 0, Math.PI * 2);
			ctx.fill();
			st.y += st.v;
			if (st.y > h) { st.y = 0; st.x = Math.random() * w; }
		}

		ctx.font = fontSize + 'px "Fira Code", monospace';
		for (var i = 0; i < drops.length; i++) {
			var text = chars[Math.floor(Math.random() * chars.length)];
			var x = i * fontSize;
			var y = drops[i] * fontSize;
			ctx.fillStyle = Math.random() > 0.975 ? '#00e87a' : '#00cfff';
			ctx.fillText(text, x, y);
			if (y > h && Math.random() > 0.975) {
				drops[i] = 0;
			}
			drops[i]++;
		}
		raf = requestAnimationFrame(draw);
	}

	function start() { if (!raf) { raf = requestAnimationFrame(draw); } }
	function stop() { if (raf) { cancelAnimationFrame(raf); raf = null; } }

	resize();
	start();

	window.addEventListener('resize', resize);
	document.addEventListener('visibilitychange', function () {
		if (document.hidden) { stop(); } else { start(); }
	});
}());
</script>

<?php wp_footer(); ?>
</body>
</html>
