<?php
/*
Template Name: Front Page
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = vpdl_pdm_brand_info();
$pulse    = vpdl_pdm_pulse_urls();
$img_base = get_stylesheet_directory_uri() . '/assets/img/';
$logo_url = $img_base . 'logo.png';

$top_banner_text = 'Serving Homeowners, Landlords & Developers All Over the UK';

$scopes = array(
	array( 'title' => 'Ground Floor', 'sub' => 'Rear & Side Extensions' ),
	array( 'title' => 'Loft / Dormer', 'sub' => 'Roof & Attic Schemes' ),
	array( 'title' => 'Class MA', 'sub' => 'Prior Approval Routes' ),
	array( 'title' => 'Other', 'sub' => 'Change of Use & Custom' ),
);

$steps = array(
	array( 'STEP 01', 'Measured Survey', 'We visit your property or review existing plans to capture accurate measurements, elevations, and site boundaries.' ),
	array( 'STEP 02', 'Concept Design', 'We prepare clear floor plans, elevations, and 3D views tailored to your brief and local council guidelines.' ),
	array( 'STEP 03', 'Planning Permission', 'We submit your application to the council, liaise with the planning officer, and handle follow-up questions.' ),
	array( 'STEP 04', 'Project Handover', 'Log in to your Pulse account anytime to view your estimate, check progress, and download your approved PDF drawings.' ),
);

$recent_approvals = array(
	array( 'type' => 'Loft Main Dormer', 'loc' => 'West London, UB3', 'date' => 'Approved · Prior Approval', 'img' => '3.jpg' ),
	array( 'type' => 'Front & Side Extension', 'loc' => 'South Wales, NP19', 'date' => 'Approved · Full Planning', 'img' => '4.jpg' ),
	array( 'type' => 'Rear Extension & Garden', 'loc' => 'Bristol, BS1', 'date' => 'Approved · Permitted Dev.', 'img' => '6.jpg' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0]['title'] ), $pulse['estimate'] );
$whatsapp_expert_url  = add_query_arg( 'text', rawurlencode( 'Hi VPDL, I would like to speak to an expert about my planning and design project.' ), $brand['whatsapp'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="pdm-topbar">
		<div class="pdm-wrap pdm-topbar-inner">
			<span><?php echo esc_html( $top_banner_text ); ?></span>
			<span>
				<a href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</div>

	<header class="pdm-header">
		<div class="pdm-wrap pdm-nav-inner">
			<a class="pdm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Planning Design Logo">
				<?php endif; ?>
				<span class="pdm-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="pdm-actions">
				<a class="pdm-btn pdm-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
				<a class="pdm-btn pdm-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="pdm-btn pdm-btn-primary" id="pdmHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Hero & Direct Pulse Entry -->
		<section class="pdm-hero">
			<div class="pdm-wrap pdm-hero-grid">
				<div>
					<span class="pdm-kicker">Planning Design &amp; Approvals · All Over the UK</span>
					<h1>Architectural <span>design &amp; planning</span> made simple.</h1>
					<p class="pdm-lead">From your first measured site survey and concept drawings to council planning approval, we handle every step and keep all your files and estimates ready in one place.</p>
					<div class="pdm-actions">
						<a class="pdm-btn pdm-btn-primary" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
						<a class="pdm-btn pdm-btn-dark" id="pdmHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
						<a class="pdm-btn pdm-btn-ghost" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
					</div>
					<div class="pdm-trust-strip">
						<span><i>✓</i> Registered in England</span>
						<span><i>✓</i> All Over the UK</span>
						<span><i>✓</i> Live Pulse Updates</span>
					</div>
				</div>
				<div class="pdm-hero-media">
					<img src="<?php echo esc_url( $img_base . '22.jpg' ); ?>" alt="VPDL UK Architectural Planning Design and Home Extension">
					<div class="pdm-hero-float">
						<div>
							<small>PDM Project Workflow</small>
							<strong>Survey · Design · Approval</strong>
						</div>
						<span>Pulse Ready ↗</span>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 2: Interactive Scope Selector, Process & Work Examples -->
		<section class="pdm-section">
			<div class="pdm-wrap">
				<div class="pdm-scope-band">
					<h2>Planning a change to your property?</h2>
					<p>Choose your project type below to create your budget estimate right away.</p>
					<div class="pdm-scope-grid" role="group" aria-label="Select project scope">
						<?php foreach ( $scopes as $idx => $scope ) : ?>
							<button
								type="button"
								class="pdm-scope-tile <?php echo 0 === $idx ? 'is-active' : ''; ?>"
								data-estimate-url="<?php echo esc_url( add_query_arg( 'scope', rawurlencode( $scope['title'] ), $pulse['estimate'] ) ); ?>"
							>
								<span class="pdm-scope-icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
								</span>
								<span><?php echo esc_html( $scope['title'] ); ?></span>
								<small><?php echo esc_html( $scope['sub'] ); ?></small>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="pdm-section-head">
					<h2>How We Work</h2>
					<p>Four clear steps from your initial survey to council approval and final drawings.</p>
				</div>

				<div class="pdm-process-grid">
					<?php foreach ( $steps as $step ) : ?>
						<article class="pdm-step-card">
							<span class="pdm-step-num"><?php echo esc_html( $step[0] ); ?></span>
							<h4><?php echo esc_html( $step[1] ); ?></h4>
							<p><?php echo esc_html( $step[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="pdm-section-head">
					<h2>Examples of Our Work</h2>
					<p>Explore our architectural drawing packs and recent client projects.</p>
				</div>

				<div class="pdm-tabs-nav" role="tablist">
					<button type="button" class="pdm-tab-btn is-active" data-tab="drawings" role="tab" aria-selected="true">Architectural Drawings</button>
					<button type="button" class="pdm-tab-btn" data-tab="studies" role="tab" aria-selected="false">Case Studies</button>
				</div>

				<div class="pdm-work-grid pdm-work-panel is-active" id="pdmPanel-drawings">
					<a class="pdm-work-card" href="<?php echo esc_url( $default_estimate_url ); ?>">
						<img src="<?php echo esc_url( $img_base . '2.jpg' ); ?>" alt="UK Planning Drawings and Proposed Design Pack">
						<div class="pdm-work-body">
							<small>PDM Drawing Pack</small>
							<h4>Proposed Plans &amp; Elevations</h4>
							<p>Create your budget estimate to see what is included in your extension or conversion drawing pack.</p>
						</div>
					</a>
					<a class="pdm-work-card" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">
						<img src="<?php echo esc_url( $img_base . '11.jpg' ); ?>" alt="Pulse Customer Estimates and Concept Design View">
						<div class="pdm-work-body">
							<small>Project Concept Designs</small>
							<h4>View Quotes &amp; Concept Drawings</h4>
							<p>Open your Pulse account to review your project concept designs, quotes, and PDF downloads.</p>
						</div>
					</a>
				</div>

				<div class="pdm-work-grid pdm-work-panel" id="pdmPanel-studies">
					<a class="pdm-work-card" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">
						<img src="<?php echo esc_url( $img_base . '5.jpg' ); ?>" alt="Rear and Wrap-Around Residential Extension Case Study">
						<div class="pdm-work-body">
							<small>Residential Extension</small>
							<h4>Full Rear &amp; Wrap-Around Scheme</h4>
							<p>Message our team on WhatsApp to talk through what is possible for your property.</p>
						</div>
					</a>
					<a class="pdm-work-card" href="<?php echo esc_url( $pulse['contact'] ); ?>">
						<img src="<?php echo esc_url( $img_base . '1.jpg' ); ?>" alt="Class MA Commercial to Residential Conversion Project">
						<div class="pdm-work-body">
							<small>Commercial to Residential</small>
							<h4>Class MA Prior Approval Pack</h4>
							<p>Send us your site details so our planning specialists can outline your next steps.</p>
						</div>
					</a>
				</div>
			</div>
		</section>

		<!-- Section 3: Recent Approvals & Action Band -->
		<section class="pdm-approvals-section">
			<div class="pdm-wrap">
				<div class="pdm-section-head">
					<h2>In the last 30 days, we cleared 70+ submissions</h2>
					<p>A snapshot of recent planning and design approvals across our UK regions.</p>
				</div>

				<div class="pdm-approvals-grid">
					<?php foreach ( $recent_approvals as $item ) : ?>
						<article class="pdm-approval-card">
							<img src="<?php echo esc_url( $img_base . $item['img'] ); ?>" alt="<?php echo esc_attr( $item['type'] . ' in ' . $item['loc'] ); ?>">
							<div class="pdm-approval-body">
								<small><?php echo esc_html( $item['date'] ); ?></small>
								<h4><?php echo esc_html( $item['type'] ); ?></h4>
								<p><?php echo esc_html( $item['loc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="pdm-cta-band">
					<div>
						<span class="pdm-kicker pdm-kicker-light">Start Your Project</span>
						<h2>Ready to plan your next space?</h2>
						<p>Get started online below, or reach our team at <?php echo esc_html( $brand['email'] ); ?> and WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="pdm-actions">
						<a class="pdm-btn pdm-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs ↗</a>
						<a class="pdm-btn pdm-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="pdm-footer">
		<div class="pdm-wrap pdm-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · All Over the UK</span>
			<span class="pdm-footer-links">
				<a href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</footer>

	<script>
	(function() {
		var tiles = document.querySelectorAll('.pdm-scope-tile');
		var headerBtn = document.getElementById('pdmHeaderEstimateBtn');
		var heroBtn = document.getElementById('pdmHeroEstimateBtn');

		function updateEstimateUrls(url) {
			if (!url) return;
			if (headerBtn) headerBtn.setAttribute('href', url);
			if (heroBtn) heroBtn.setAttribute('href', url);
		}

		var activeTile = document.querySelector('.pdm-scope-tile.is-active');
		if (activeTile) {
			updateEstimateUrls(activeTile.getAttribute('data-estimate-url'));
		}

		tiles.forEach(function(tile) {
			tile.addEventListener('click', function() {
				tiles.forEach(function(t) { t.classList.remove('is-active'); });
				tile.classList.add('is-active');
				updateEstimateUrls(tile.getAttribute('data-estimate-url'));
			});
		});

		var tabBtns = document.querySelectorAll('.pdm-tab-btn');
		var panels = document.querySelectorAll('.pdm-work-panel');
		tabBtns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var target = btn.getAttribute('data-tab');
				tabBtns.forEach(function(b) {
					b.classList.remove('is-active');
					b.setAttribute('aria-selected', 'false');
				});
				panels.forEach(function(p) { p.classList.remove('is-active'); });
				btn.classList.add('is-active');
				btn.setAttribute('aria-selected', 'true');
				var el = document.getElementById('pdmPanel-' + target);
				if (el) el.classList.add('is-active');
			});
		});
	})();
	</script>

<?php wp_footer(); ?>
</body>
</html>