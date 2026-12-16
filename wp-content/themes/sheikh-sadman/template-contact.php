<?php
/**
 * Template Name: Contact Page
 *
 * Contact page with scoped form and layout styles.
 *
 * @package Sheikh_Sadman
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ss_contact_fallback_shortcode = '[contact-form-7 id="d01fb59" title="Contact form"]';
?>

<style>
#contact {
	--color-void:        #050b1c;
	--color-deep-navy:   #081230;
	--color-nebula:      #0d1b44;
	--color-glass:       rgba(16, 30, 66, 0.35);
	--color-glass-soft:  rgba(24, 40, 82, 0.28);
	--color-cyan:        #00cfff;
	--color-purple:      #6c63ff;
	--color-cyan-dim:    rgba(0, 207, 255, 0.14);
	--color-cyan-faint:  rgba(0, 207, 255, 0.05);
	--color-white:       #f0f8ff;
	--color-white-muted: rgba(240, 248, 255, 0.62);
	--color-border:      rgba(140, 180, 255, 0.16);
	--color-border-hot:  rgba(0, 207, 255, 0.55);
	--color-error:       #ff4d6d;

	--text-xs:   0.72rem;
	--text-sm:   0.85rem;
	--text-base: 1rem;
	--text-lg:   1.15rem;
	--text-xl:   1.4rem;
	--text-2xl:  1.75rem;
	--text-3xl:  2.2rem;
	--text-4xl:  2.8rem;
	--text-5xl:  3.4rem;

	--space-1:  8px;
	--space-2:  16px;
	--space-2-5: 20px;
	--space-3:  24px;
	--space-4:  32px;
	--space-5:  40px;
	--space-6:  48px;
	--space-8:  64px;
	--space-10: 80px;
	--space-12: 96px;
	--space-16: 128px;

	--radius-card: 22px;
	--radius-sub:  14px;
	--radius-input: 12px;
	position: relative;
	overflow: hidden;
	background:
		radial-gradient(120% 120% at 15% 0%, var(--color-nebula) 0%, var(--color-void) 55%),
		var(--color-void);
	padding: var(--space-12) 0;
	isolation: isolate;
}
#contact .glow {
	position: absolute;
	border-radius: 50%;
	pointer-events: none;
	z-index: 0;
	filter: blur(40px);
}
#contact .glow.one {
	top: -160px;
	left: -120px;
	width: 620px;
	height: 620px;
	background: radial-gradient(circle, rgba(0, 229, 255, 0.10) 0%, transparent 62%);
}
#contact .glow.two {
	bottom: -200px;
	right: -140px;
	width: 680px;
	height: 680px;
	background: radial-gradient(circle, rgba(124, 92, 255, 0.12) 0%, transparent 62%);
}
#contact .glow.three {
	top: 40%;
	left: 45%;
	width: 420px;
	height: 420px;
	transform: translate(-50%, -50%);
	background: radial-gradient(circle, rgba(0, 229, 255, 0.05) 0%, transparent 65%);
}

#contact .contact-shell {
	max-width: 1180px;
	margin: 0 auto;
	padding: 0 32px;
	position: relative;
	z-index: 2;
}

#contact .contact-inner {
	position: relative;
	z-index: 2;
	display: grid;
	grid-template-columns: 1fr 1.05fr;
	gap: var(--space-5);
	align-items: stretch;
	margin-top: var(--space-6);
}

#contact .glass-card {
	position: relative;
	background: var(--color-glass);
	border: 1px solid var(--color-border);
	border-radius: var(--radius-card);
	backdrop-filter: blur(22px) saturate(140%);
	-webkit-backdrop-filter: blur(22px) saturate(140%);
	padding: var(--space-5);
	overflow: hidden;
	box-shadow:
		0 20px 60px rgba(2, 8, 24, 0.45),
		inset 0 1px 0 rgba(255, 255, 255, 0.06);
}
#contact .contact-left { display: flex; flex-direction: column; }
#contact .section-tag {
	display: inline-block;
	font-family: 'Inter', sans-serif;
	font-size: var(--text-xs);
	font-weight: 600;
	letter-spacing: 0.28em;
	text-transform: uppercase;
	color: var(--color-cyan);
	margin-bottom: var(--space-2);
}
#contact .contact-heading {
	font-family: 'Space Grotesk', sans-serif;
	font-weight: 700;
	font-size: clamp(1.75rem, 3vw, 2.4rem);
	line-height: 1.1;
	color: var(--color-white);
	margin: 0 0 var(--space-3);
	letter-spacing: -0.03em;
}
#contact .contact-heading em {
	font-style: normal;
	color: var(--color-cyan);
}
#contact .contact-subtext {
	font-family: 'Inter', sans-serif;
	font-weight: 300;
	font-size: var(--text-base);
	color: var(--color-white-muted);
	max-width: 420px;
	line-height: 1.75;
	margin: 0 0 var(--space-5);
}

#contact .info-cards {
	display: flex;
	flex-direction: column;
	gap: var(--space-2);
	flex: 1 1 auto;
	justify-content: space-between;
}
#contact .info-card {
	flex: 0 0 auto;
	display: flex;
	align-items: center;
	gap: var(--space-2);
	padding: var(--space-2) var(--space-2-5);
	background: var(--color-glass-soft);
	border: 1px solid var(--color-border);
	border-radius: var(--radius-sub);
	backdrop-filter: blur(6px);
	-webkit-backdrop-filter: blur(6px);
	text-decoration: none;
	transition: transform 0.32s cubic-bezier(0.23, 1, 0.32, 1),
		border-color 0.32s ease,
		box-shadow 0.32s ease,
		background 0.32s ease;
}
#contact .info-card:hover {
	transform: translateY(-3px);
	border-color: var(--color-border-hot);
	background: rgba(24, 40, 82, 0.42);
	box-shadow: 0 12px 30px rgba(0, 229, 255, 0.12);
}
#contact .info-card .ic-icon {
	flex: 0 0 auto;
	width: 46px;
	height: 46px;
	display: flex;
	align-items: center;
	justify-content: center;
	border: 1px solid var(--color-border);
	border-radius: 12px;
	color: var(--color-cyan);
	background: linear-gradient(145deg, rgba(0, 229, 255, 0.10), rgba(124, 92, 255, 0.08));
}
#contact .info-card .ic-icon svg {
	width: 20px;
	height: 20px;
}
#contact .info-card .ic-body {
	display: flex;
	flex-direction: column;
	gap: 2px;
	min-width: 0;
	flex: 1 1 auto;
}
#contact .info-card .ic-label {
	font-family: 'Inter', sans-serif;
	font-size: var(--text-xs);
	font-weight: 400;
	letter-spacing: 0.08em;
	text-transform: uppercase;
	color: var(--color-white-muted);
}
#contact .info-card .ic-value {
	font-family: 'Inter', sans-serif;
	font-size: var(--text-sm);
	font-weight: 500;
	color: var(--color-white);
	word-break: break-word;
}
#contact .info-card .ic-arrow {
	flex: 0 0 auto;
	width: 32px;
	height: 32px;
	display: flex;
	align-items: center;
	justify-content: center;
	border: 1px solid var(--color-border);
	border-radius: 50%;
	color: var(--color-white-muted);
	transition: transform 0.3s ease, color 0.3s ease, border-color 0.3s ease;
}
#contact .info-card:hover .ic-arrow {
	color: var(--color-cyan);
	border-color: var(--color-border-hot);
	transform: rotate(-45deg) scale(1.05);
}
#contact .info-card .ic-arrow svg { width: 15px; height: 15px; }

#contact .form-card { display: flex; flex-direction: column; }
#contact .form-head {
	margin: 0 0 var(--space-4);
}
#contact .form-title {
	font-family: 'Space Grotesk', sans-serif;
	font-weight: 700;
	font-size: clamp(1.5rem, 2.4vw, 1.9rem);
	color: var(--color-white);
	margin: 0;
	letter-spacing: -0.03em;
	line-height: 1.1;
}
#contact .form-subtitle {
	display: block;
	font-family: 'Inter', sans-serif;
	font-size: var(--text-sm);
	font-weight: 300;
	color: var(--color-white-muted);
	margin-top: 6px;
	letter-spacing: 0;
}
#contact .form-card .wpcf7,
#contact .form-card .entry-content {
	width: 100%;
	flex: 1 1 auto;
	display: flex;
	flex-direction: column;
}
#contact .form-card .wpcf7 form,
#contact .form-card .entry-content > form {
	flex: 1 1 auto;
	display: flex;
	flex-direction: column;
	gap: var(--space-2);
}
#contact .form-card form p {
	margin: 0;
	flex: 1 1 auto;
	display: flex;
	flex-direction: column;
	gap: var(--space-2);
	position: relative;
}
#contact .form-card form p > label:has(textarea) {
	flex: 1 1 auto;
	display: flex;
	flex-direction: column;
}
#contact .form-card form p > label:has(textarea) .wpcf7-form-control-wrap {
	display: flex;
	flex: 1 1 auto;
}
#contact .form-card textarea { flex: 1 1 auto; }
#contact .form-card form p > label { margin: 0; }
#contact .form-card form br { display: none; }



#contact .form-card label {
	display: block;
	font-family: 'Inter', sans-serif;
	font-size: var(--text-xs);
	font-weight: 500;
	letter-spacing: 0.1em;
	text-transform: uppercase;
	color: var(--color-white-muted);
	margin-bottom: var(--space-1);
}
#contact .form-card .wpcf7-form-control-wrap { display: block; width: 100%; }
#contact .form-card input[type="text"],
#contact .form-card input[type="email"],
#contact .form-card input[type="tel"],
#contact .form-card input[type="url"],
#contact .form-card input[type="number"],
#contact .form-card textarea {
	display: block;
	box-sizing: border-box;
	height: 54px;
	background: rgba(8, 18, 44, 0.55);
	border: 1px solid var(--color-border);
	color: var(--color-white);
	font-family: 'Inter', sans-serif;
	font-size: 0.95rem;
	line-height: 1.4;
	border-radius: var(--radius-input);
	padding: 0 var(--space-3);
	width: 100%;
	outline: none;
	transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}
#contact .form-card textarea {
	height: auto;
	min-height: 150px;
	padding: 14px var(--space-3);
	resize: vertical;
}
#contact .form-card input::placeholder,
#contact .form-card textarea::placeholder { color: rgba(240, 248, 255, 0.34); }
#contact .form-card input:focus,
#contact .form-card textarea:focus {
	border-color: var(--color-border-hot);
	background: rgba(8, 18, 44, 0.75);
	box-shadow: 0 0 0 3px var(--color-cyan-dim), 0 0 24px rgba(0, 229, 255, 0.08);
}

#contact .form-card input[type="submit"],
#contact .submit-btn {
	position: relative;
	overflow: hidden;
	background: linear-gradient(120deg, var(--color-cyan), var(--color-purple));
	background-size: 180% 100%;
	background-position: 0% 50%;
	color: #05122a;
	font-family: 'Inter', sans-serif;
	font-weight: 600;
	font-size: 0.92rem;
	letter-spacing: 0.12em;
	text-transform: uppercase;
	border: none;
	cursor: pointer;
	width: 100%;
	padding: 16px var(--space-4);
	border-radius: var(--radius-input);
	margin-top: var(--space-1);
	box-shadow: 0 10px 30px rgba(0, 207, 255, 0.18);
	transition: background-position 0.5s ease, transform 0.25s ease, box-shadow 0.3s ease, color 0.3s ease;
}
#contact .form-card input[type="submit"]:hover,
#contact .submit-btn:hover {
	background-position: 100% 50%;
	color: #ffffff;
	transform: translateY(-2px);
	box-shadow: 0 16px 40px rgba(108, 99, 255, 0.32);
}

#contact .form-consent {
	margin: var(--space-3) 0 0;
	font-family: 'Inter', sans-serif;
	font-size: var(--text-xs);
	font-weight: 300;
	line-height: 1.6;
	color: var(--color-white-muted);
	text-align: center;
}
#contact .form-consent a {
	color: var(--color-cyan);
	text-decoration: none;
	border-bottom: 1px solid transparent;
	transition: border-color 0.25s ease, color 0.25s ease;
}
#contact .form-consent a:hover {
	color: var(--color-white);
	border-bottom-color: var(--color-cyan);
}

#contact .wpcf7 form .wpcf7-response-output {
	margin: var(--space-3) 0 0;
	padding: var(--space-1) var(--space-2);
	border-radius: var(--radius-input);
	font-family: 'Inter', sans-serif;
	font-size: var(--text-sm);
	color: var(--color-white);
}
#contact .wpcf7 form .wpcf7-response-output:empty,
#contact .wpcf7 form.init .wpcf7-response-output {
	display: none;
	margin: 0;
	padding: 0;
	border: 0;
}

#contact .wpcf7-not-valid-tip {
	color: var(--color-error);
	font-family: 'Inter', sans-serif;
	font-size: var(--text-xs);
	margin-top: 4px;
}
#contact .wpcf7 form.invalid .wpcf7-response-output,
#contact .wpcf7 form.unaccepted .wpcf7-response-output {
	border: 1px solid var(--color-error);
}
#contact .wpcf7 form.sent .wpcf7-response-output {
	border: 1px solid var(--color-cyan);
}
#contact .wpcf7-not-valid {
	border-color: var(--color-error) !important;
}
#contact .wpcf7-spinner {
	position: absolute;
	left: 50%;
	bottom: 14px;
	transform: translateX(-50%);
	margin: 0;
}


#contact a:focus-visible,
#contact button:focus-visible,
#contact input:focus-visible,
#contact textarea:focus-visible {
	outline: 2px solid var(--color-cyan);
	outline-offset: 2px;
}

@media (min-width: 640px) and (max-width: 1023px) {
	#contact .contact-inner {
		grid-template-columns: 1fr;
		gap: var(--space-4);
	}
}

@media (max-width: 639px) {
	#contact { padding: var(--space-8) 0; }
	#contact .contact-shell { padding: 0 18px; }
	#contact .contact-inner {
		display: flex;
		flex-direction: column;
		gap: var(--space-3);
		margin-top: var(--space-4);
	}
	#contact .glass-card { padding: var(--space-4) var(--space-3); }
	#contact .form-card input[type="text"],
	#contact .form-card input[type="email"],
	#contact .form-card input[type="tel"],
	#contact .form-card input[type="url"],
	#contact .form-card input[type="number"],
	#contact .form-card textarea {
		font-size: 1rem;
	}
}

@media (prefers-reduced-motion: reduce) {
	#contact *,
	#contact *::before,
	#contact *::after {
		animation: none !important;
		transition: none !important;
	}
}
</style>

<main id="main-content">
<section id="contact">
	<span class="glow one" aria-hidden="true"></span>
	<span class="glow two" aria-hidden="true"></span>
	<span class="glow three" aria-hidden="true"></span>

	<div class="contact-shell">
		<div class="contact-inner">

			<div class="glass-card contact-left reveal">
				<span class="section-tag"><?php esc_html_e( 'CONTACT', 'sheikh-sadman' ); ?></span>
				<h2 class="contact-heading"><?php esc_html_e( 'Get In', 'sheikh-sadman' ); ?> <em><?php esc_html_e( 'Touch', 'sheikh-sadman' ); ?></em></h2>
				<p class="contact-subtext"><?php esc_html_e( 'Have a project in mind or just want to say hello? Send a transmission and I will get back to you within 24 hours. Available for freelance work worldwide.', 'sheikh-sadman' ); ?></p>

				<div class="info-cards">
					<a class="info-card" href="mailto:hello@sadman.dev">
						<span class="ic-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg>
						</span>
						<span class="ic-body">
							<span class="ic-label"><?php esc_html_e( 'Email Address', 'sheikh-sadman' ); ?></span>
							<span class="ic-value">hello@sadman.dev</span>
						</span>
						<span class="ic-arrow" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
						</span>
					</a>
					<div class="info-card" data-type="call">
						<span class="ic-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						</span>
						<span class="ic-body">
							<span class="ic-label"><?php esc_html_e( 'Phone Number', 'sheikh-sadman' ); ?></span>
							<span class="ic-value">+880 1XXX-XXXXXX</span>
						</span>
						<span class="ic-arrow" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
						</span>
					</div>
					<div class="info-card" data-type="location">
						<span class="ic-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</span>
						<span class="ic-body">
							<span class="ic-label"><?php esc_html_e( 'Based In', 'sheikh-sadman' ); ?></span>
							<span class="ic-value">Dhaka, Bangladesh</span>
						</span>
						<span class="ic-arrow" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
						</span>
					</div>
				</div>
			</div>

			<div class="glass-card form-card reveal">
				<div class="form-head">
					<h3 class="form-title"><?php esc_html_e( 'Send a Message', 'sheikh-sadman' ); ?></h3>
					<span class="form-subtitle"><?php esc_html_e( 'Fill out the form and I will reply within 24 hours.', 'sheikh-sadman' ); ?></span>
				</div>
				<?php
				$ss_has_content = false;
				while ( have_posts() ) :
					the_post();
					if ( trim( get_the_content() ) ) {
						$ss_has_content = true;
						echo '<div class="entry-content">';
						the_content();
						echo '</div>';
					}
				endwhile;

				if ( ! $ss_has_content ) {
					echo do_shortcode( $ss_contact_fallback_shortcode );
				}

				$ss_privacy_url = ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() )
					? get_privacy_policy_url()
					: home_url( '/privacy-policy/' );
				?>
				<p class="form-consent">
					<?php
					printf(
						esc_html__( 'By submitting this form, you agree to our %s.', 'sheikh-sadman' ),
						'<a href="' . esc_url( $ss_privacy_url ) . '">' . esc_html__( 'Privacy Policy', 'sheikh-sadman' ) . '</a>'
					);
					?>
				</p>
			</div>

		</div>
	</div>
</section>
</main>

<?php
get_footer();
