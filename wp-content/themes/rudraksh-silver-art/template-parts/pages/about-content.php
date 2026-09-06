<?php
/**
 * About Us page — premium structured content for Rudrakash Silver Art (RSA).
 * Content is rendered as brand UI sections (not raw text dump).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$partners = array(
	array( 'label' => __( 'Jewellery retailers', 'rudraksh-silver-art' ), 'icon' => '◆' ),
	array( 'label' => __( 'Jewellery wholesalers', 'rudraksh-silver-art' ), 'icon' => '◇' ),
	array( 'label' => __( 'Jewellery distributors', 'rudraksh-silver-art' ), 'icon' => '✦' ),
	array( 'label' => __( 'Jewellery showrooms', 'rudraksh-silver-art' ), 'icon' => '✧' ),
	array( 'label' => __( 'Online sellers and e-commerce businesses', 'rudraksh-silver-art' ), 'icon' => '▣' ),
	array( 'label' => __( 'Wedding and event gift suppliers', 'rudraksh-silver-art' ), 'icon' => '♤' ),
	array( 'label' => __( 'Individual bulk buyers', 'rudraksh-silver-art' ), 'icon' => '○' ),
);

$products = array(
	__( 'Silver Payal (Anklets)', 'rudraksh-silver-art' ),
	__( 'Silver Toe Rings (Bichiya)', 'rudraksh-silver-art' ),
	__( 'Silver Chains', 'rudraksh-silver-art' ),
	__( 'Silver Bracelets', 'rudraksh-silver-art' ),
	__( 'Silver Rings', 'rudraksh-silver-art' ),
	__( 'Silver Pendants', 'rudraksh-silver-art' ),
	__( 'Silver Necklaces', 'rudraksh-silver-art' ),
	__( 'Silver Earrings', 'rudraksh-silver-art' ),
	__( 'Silver Belt (Kardhani)', 'rudraksh-silver-art' ),
	__( 'Silver Rakhi', 'rudraksh-silver-art' ),
	__( 'Silver Coins', 'rudraksh-silver-art' ),
	__( 'Silver Idols', 'rudraksh-silver-art' ),
	__( 'Pooja Items (Swastik, Eye, Chand-Suraj and more)', 'rudraksh-silver-art' ),
	__( 'Silver Bartan: plates, spoons, bowls, jug sets, glasses, diya and more', 'rudraksh-silver-art' ),
	__( 'Customized Silver Jewellery', 'rudraksh-silver-art' ),
);

$differences = array(
	array(
		'title' => __( 'Premium quality silver', 'rudraksh-silver-art' ),
		'text'  => __( 'Genuine silver products with clean finishing you can trust at wholesale scale.', 'rudraksh-silver-art' ),
		'icon'  => '✦',
	),
	array(
		'title' => __( 'Fine finishing', 'rudraksh-silver-art' ),
		'text'  => __( 'Every piece is finished with care so retailers receive jewellery that stands out on display.', 'rudraksh-silver-art' ),
		'icon'  => '◇',
	),
	array(
		'title' => __( 'Customer-first approach', 'rudraksh-silver-art' ),
		'text'  => __( 'A genuine focus on the customer — from first enquiry to after-sales support.', 'rudraksh-silver-art' ),
		'icon'  => '♥',
	),
	array(
		'title' => __( 'Trendy & custom designs', 'rudraksh-silver-art' ),
		'text'  => __( 'We take on trendy designs as well as fully customized jewellery requests.', 'rudraksh-silver-art' ),
		'icon'  => '✧',
	),
	array(
		'title' => __( 'Competitive pricing', 'rudraksh-silver-art' ),
		'text'  => __( 'Priced so retailers and bulk buyers get real value without compromising quality.', 'rudraksh-silver-art' ),
		'icon'  => '₹',
	),
	array(
		'title' => __( 'Strict QC & fast delivery', 'rudraksh-silver-art' ),
		'text'  => __( 'Every piece goes through quality checks before dispatch, with short timelines and responsive support.', 'rudraksh-silver-art' ),
		'icon'  => '✔',
	),
);

$partner_values = array(
	array( 'title' => __( '925 hallmarked silver jewellery', 'rudraksh-silver-art' ), 'icon' => '✦' ),
	array( 'title' => __( 'Premium quality and fine finish', 'rudraksh-silver-art' ), 'icon' => '◇' ),
	array( 'title' => __( 'Bulk order capability', 'rudraksh-silver-art' ), 'icon' => '▣' ),
	array( 'title' => __( 'Strict quality control on every batch', 'rudraksh-silver-art' ), 'icon' => '✔' ),
	array( 'title' => __( 'Timely and fast delivery', 'rudraksh-silver-art' ), 'icon' => '⚡' ),
	array( 'title' => __( 'Export quality standards', 'rudraksh-silver-art' ), 'icon' => '✧' ),
	array( 'title' => __( 'Modern and trendy designs', 'rudraksh-silver-art' ), 'icon' => '◆' ),
	array( 'title' => __( 'Secure and professional packaging', 'rudraksh-silver-art' ), 'icon' => '▣' ),
	array( 'title' => __( 'Reliable, responsive customer support', 'rudraksh-silver-art' ), 'icon' => '♥' ),
);

$address = trim( (string) rsa_get( 'rsa_address', 'Krishnan Puram, Near Birla Mandir, Vrindavan Road, Mathura – 281003, Uttar Pradesh, India' ) );
$phone   = trim( (string) rsa_get( 'rsa_phone', '' ) );
$email   = trim( (string) rsa_get( 'rsa_email', '' ) );
?>

<!-- Intro + stats -->
<section class="rsa-about-page__intro" aria-labelledby="rsa-about-intro-heading">
	<div class="container">
		<div class="rsa-about-page__intro-grid">
			<div class="rsa-about-page__intro-copy" data-animation="fade-up">
				<span class="rsa-section-badge"><?php esc_html_e( 'About Us', 'rudraksh-silver-art' ); ?></span>
				<h2 id="rsa-about-intro-heading" class="rsa-section-title">
					<?php esc_html_e( 'Rudrakash Silver Art (RSA)', 'rudraksh-silver-art' ); ?>
				</h2>
				<p class="rsa-about-page__lead">
					<?php esc_html_e( 'Welcome to Rudrakash Silver Art (RSA). A name built over the years on trust, craftsmanship and quality. We are based in Mathura and work as a silver jewellery supplier and wholesaler, serving retailers, distributors and businesses all over India. Our products are made from premium 925 hallmarked silver.', 'rudraksh-silver-art' ); ?>
				</p>
			</div>
			<div class="rsa-about-page__stats" data-animation="fade-up" data-delay="80">
				<div class="rsa-about-page__stat">
					<strong>2017</strong>
					<span><?php esc_html_e( 'Established', 'rudraksh-silver-art' ); ?></span>
				</div>
				<div class="rsa-about-page__stat">
					<strong>15+</strong>
					<span><?php esc_html_e( 'Years in the trade', 'rudraksh-silver-art' ); ?></span>
				</div>
				<div class="rsa-about-page__stat">
					<strong>925</strong>
					<span><?php esc_html_e( 'Hallmarked silver', 'rudraksh-silver-art' ); ?></span>
				</div>
				<div class="rsa-about-page__stat">
					<strong><?php esc_html_e( 'Pan India', 'rudraksh-silver-art' ); ?></strong>
					<span><?php esc_html_e( 'Retail & wholesale supply', 'rudraksh-silver-art' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Our Story -->
<section class="rsa-about-page__story" aria-labelledby="rsa-about-story-heading">
	<div class="container">
		<div class="rsa-about-page__story-card" data-animation="fade-up">
			<span class="rsa-section-badge"><?php esc_html_e( 'Our Story', 'rudraksh-silver-art' ); ?></span>
			<h2 id="rsa-about-story-heading" class="rsa-section-title">
				<?php esc_html_e( 'Built on trust, craftsmanship and quality', 'rudraksh-silver-art' ); ?>
			</h2>
			<div class="rsa-about-page__prose">
				<p><?php esc_html_e( 'Rudrakash Silver Art (RSA) was established in 2017 with a vision to create premium quality silver jewellery that blends traditional Indian craftsmanship with modern design. From day one our focus has stayed the same: genuine silver products, clean finishing and complete customer satisfaction.', 'rudraksh-silver-art' ); ?></p>
				<p><?php esc_html_e( 'RSA was founded by Bankey Lal Agrawal on a strong commitment to quality and trust. What began as a small effort to serve the local jewellery trade has since grown into a business that now works with retailers, wholesalers and online customers across the country. Backed by 15+ years of experience in the trade, RSA has built a name as a reliable silver payal wholesaler, a trusted silver bichiya (toe ring) wholesaler and an overall silver jewellery supplier based in Mathura.', 'rudraksh-silver-art' ); ?></p>
			</div>
			<div class="rsa-about-page__founder">
				<span class="rsa-about-page__founder-label"><?php esc_html_e( 'Founded by', 'rudraksh-silver-art' ); ?></span>
				<strong>Bankey Lal Agrawal</strong>
			</div>
		</div>
	</div>
</section>

<!-- Mission + Vision -->
<section class="rsa-about-page__mv" aria-label="<?php esc_attr_e( 'Mission and Vision', 'rudraksh-silver-art' ); ?>">
	<div class="container">
		<div class="rsa-about-page__mv-grid">
			<article class="rsa-about-page__mv-card rsa-about-page__mv-card--mission" data-animation="fade-up">
				<span class="rsa-about-page__mv-icon" aria-hidden="true">◎</span>
				<span class="rsa-section-badge"><?php esc_html_e( 'Our Mission', 'rudraksh-silver-art' ); ?></span>
				<h2 class="rsa-about-page__mv-title"><?php esc_html_e( 'Quality with transparent business practices', 'rudraksh-silver-art' ); ?></h2>
				<p><?php esc_html_e( 'To provide high quality silver jewellery with exceptional craftsmanship and transparent business practices. We aim for outstanding customer satisfaction and want to make premium silver jewellery accessible to customers across India.', 'rudraksh-silver-art' ); ?></p>
			</article>
			<article class="rsa-about-page__mv-card rsa-about-page__mv-card--vision" data-animation="fade-up" data-delay="80">
				<span class="rsa-about-page__mv-icon" aria-hidden="true">✧</span>
				<span class="rsa-section-badge rsa-section-badge--light"><?php esc_html_e( 'Our Vision', 'rudraksh-silver-art' ); ?></span>
				<h2 class="rsa-about-page__mv-title"><?php esc_html_e( 'A trusted silver jewellery brand of India', 'rudraksh-silver-art' ); ?></h2>
				<p><?php esc_html_e( 'To become one of most trusted and recognized silver jewellery brands of India. A name known for quality, innovation and customer trust in Indian markets.', 'rudraksh-silver-art' ); ?></p>
			</article>
		</div>
	</div>
</section>

<!-- What Makes Us Different -->
<section class="rsa-about-page__features" aria-labelledby="rsa-about-diff-heading">
	<div class="container">
		<header class="rsa-about-page__header text-center" data-animation="fade-up">
			<span class="rsa-section-badge"><?php esc_html_e( 'What Makes Us Different', 'rudraksh-silver-art' ); ?></span>
			<h2 id="rsa-about-diff-heading" class="rsa-section-title">
				<?php esc_html_e( 'The standards we never compromise on', 'rudraksh-silver-art' ); ?>
			</h2>
			<p class="rsa-about-page__header-text">
				<?php esc_html_e( 'Our work is built around a few things we don’t compromise on. Premium quality silver, fine finishing and a genuine focus on the customer.', 'rudraksh-silver-art' ); ?>
			</p>
		</header>
		<div class="rsa-about-page__feature-grid">
			<?php foreach ( $differences as $i => $item ) : ?>
				<article class="rsa-about-page__feature-card" data-animation="fade-up" data-delay="<?php echo (int) ( $i * 50 ); ?>">
					<span class="rsa-about-page__feature-icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Who We Work With -->
<section class="rsa-about-page__partners" aria-labelledby="rsa-about-partners-heading">
	<div class="container">
		<header class="rsa-about-page__header text-center" data-animation="fade-up">
			<span class="rsa-section-badge"><?php esc_html_e( 'Who We Work With', 'rudraksh-silver-art' ); ?></span>
			<h2 id="rsa-about-partners-heading" class="rsa-section-title">
				<?php esc_html_e( 'Business partners across India', 'rudraksh-silver-art' ); ?>
			</h2>
			<p class="rsa-about-page__header-text">
				<?php esc_html_e( 'We work with a wide range of business partners and customers across India, including:', 'rudraksh-silver-art' ); ?>
			</p>
		</header>
		<div class="rsa-about-page__partner-grid">
			<?php foreach ( $partners as $i => $partner ) : ?>
				<div class="rsa-about-page__partner-card" data-animation="fade-up" data-delay="<?php echo (int) ( $i * 40 ); ?>">
					<span class="rsa-about-page__partner-icon" aria-hidden="true"><?php echo esc_html( $partner['icon'] ); ?></span>
					<span class="rsa-about-page__partner-label"><?php echo esc_html( $partner['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Product Range -->
<section class="rsa-about-page__products" aria-labelledby="rsa-about-products-heading">
	<div class="container">
		<header class="rsa-about-page__header text-center" data-animation="fade-up">
			<span class="rsa-section-badge"><?php esc_html_e( 'Our Product Range', 'rudraksh-silver-art' ); ?></span>
			<h2 id="rsa-about-products-heading" class="rsa-section-title">
				<?php esc_html_e( 'Silver jewellery built for trade & retail', 'rudraksh-silver-art' ); ?>
			</h2>
			<p class="rsa-about-page__header-text">
				<?php esc_html_e( 'As a trusted silver jewellery supplier in Mathura, we offer a wide product range built for retailers, wholesalers and individual buyers alike:', 'rudraksh-silver-art' ); ?>
			</p>
		</header>
		<div class="rsa-about-page__product-grid">
			<?php foreach ( $products as $i => $product ) : ?>
				<div class="rsa-about-page__product-card" data-animation="fade-up" data-delay="<?php echo (int) min( 300, $i * 30 ); ?>">
					<span class="rsa-about-page__product-mark" aria-hidden="true">✦</span>
					<span><?php echo esc_html( $product ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Why Partner -->
<section class="rsa-about-page__why" aria-labelledby="rsa-about-why-heading">
	<div class="container">
		<header class="rsa-about-page__header text-center" data-animation="fade-up">
			<span class="rsa-section-badge"><?php esc_html_e( 'Why Businesses Partner With Us', 'rudraksh-silver-art' ); ?></span>
			<h2 id="rsa-about-why-heading" class="rsa-section-title">
				<?php esc_html_e( 'What our partners value most', 'rudraksh-silver-art' ); ?>
			</h2>
			<p class="rsa-about-page__header-text">
				<?php esc_html_e( 'Beyond product quality, we focus on the things that actually matter for a business relationship. Bulk order capability, consistent supply, secure packaging and pricing that works at scale.', 'rudraksh-silver-art' ); ?>
			</p>
		</header>
		<div class="rsa-about-page__why-grid">
			<?php foreach ( $partner_values as $i => $item ) : ?>
				<article class="rsa-about-page__why-card" data-animation="fade-up" data-delay="<?php echo (int) ( $i * 40 ); ?>">
					<span class="rsa-about-page__why-icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Visit Us CTA -->
<section class="rsa-about-page__visit" aria-labelledby="rsa-about-visit-heading">
	<div class="container">
		<div class="rsa-about-page__visit-card" data-animation="fade-up">
			<div class="rsa-about-page__visit-copy">
				<span class="rsa-section-badge rsa-section-badge--light"><?php esc_html_e( 'Visit Us', 'rudraksh-silver-art' ); ?></span>
				<h2 id="rsa-about-visit-heading" class="rsa-about-page__visit-title">
					<?php esc_html_e( 'Rudrakash Silver Art', 'rudraksh-silver-art' ); ?>
				</h2>
				<p class="rsa-about-page__visit-address">
					<?php echo esc_html( $address ? $address : 'Krishnan Puram, Near Birla Mandir, Vrindavan Road, Mathura – 281003, Uttar Pradesh, India' ); ?>
				</p>
				<p class="rsa-about-page__visit-text">
					<?php esc_html_e( "If you're looking for a dependable silver wholesaler and distributor in Mathura, or you need a trustworthy supplier for silver chains, bracelets or kardhani, Rudrakash Silver Art is ready to work with you. Premium hallmarked silver, crafted with care and delivered with trust.", 'rudraksh-silver-art' ); ?>
				</p>
				<div class="rsa-about-page__visit-actions">
					<a class="rsa-btn rsa-btn--metallic" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php esc_html_e( 'Contact Us', 'rudraksh-silver-art' ); ?>
					</a>
					<?php if ( $phone ) : ?>
						<a class="rsa-btn rsa-btn--outline-light" href="<?php echo esc_url( rsa_phone_url() ); ?>">
							<?php echo esc_html( $phone ); ?>
						</a>
					<?php endif; ?>
					<?php if ( rsa_get( 'rsa_whatsapp', '' ) ) : ?>
						<a class="rsa-btn rsa-btn--outline-light" href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener">
							<?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?>
						</a>
					<?php endif; ?>
				</div>
				<?php if ( $email ) : ?>
					<p class="rsa-about-page__visit-email">
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
