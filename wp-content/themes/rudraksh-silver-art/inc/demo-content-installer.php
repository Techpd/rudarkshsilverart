<?php
/**
 * Demo Content Installer — run once from WP Admin or via URL param.
 * Installs 30 products, 10 testimonials, 15 FAQs, collections, blog posts.
 *
 * Access: /wp-admin/admin.php?page=rsa-theme-settings&rsa_install_demo=1&rsa_demo_nonce=<nonce>
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_menu', function() {
    add_submenu_page(
        'rsa-theme-settings',
        __( 'Demo Content', 'rudraksh-silver-art' ),
        __( 'Install Demo', 'rudraksh-silver-art' ),
        'manage_options',
        'rsa-demo-content',
        'rsa_demo_content_page'
    );
} );

function rsa_demo_content_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

    $installed = get_option( 'rsa_demo_installed', false );

    if ( isset( $_POST['rsa_install_demo'] ) && check_admin_referer( 'rsa_install_demo' ) ) {
        $result = rsa_install_demo_content();
        echo '<div class="notice notice-success"><p>' . esc_html( $result ) . '</p></div>';
        update_option( 'rsa_demo_installed', true );
        $installed = true;
    }

    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Install Demo Content', 'rudraksh-silver-art' ); ?></h1>
        <?php if ( $installed ) : ?>
            <div class="notice notice-warning"><p><?php esc_html_e( 'Demo content has already been installed. Re-installing will add duplicate content.', 'rudraksh-silver-art' ); ?></p></div>
        <?php endif; ?>
        <p><?php esc_html_e( 'This will install:', 'rudraksh-silver-art' ); ?></p>
        <ul style="list-style:disc;padding-left:20px">
            <li><?php esc_html_e( '6 Product Categories', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '30 Products', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '5 Collections', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '10 Testimonials', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '15 FAQs', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '4 Team Members', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( '4 Blog Posts', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( 'Homepage, About, Products, Contact pages', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( 'Navigation menus', 'rudraksh-silver-art' ); ?></li>
            <li><?php esc_html_e( 'ACF options (contact, design, social placeholders)', 'rudraksh-silver-art' ); ?></li>
        </ul>
        <form method="post">
            <?php wp_nonce_field( 'rsa_install_demo' ); ?>
            <input type="hidden" name="rsa_install_demo" value="1">
            <p><button type="submit" class="button button-primary button-large"><?php esc_html_e( 'Install Demo Content Now', 'rudraksh-silver-art' ); ?></button></p>
        </form>
    </div>
    <?php
}

function rsa_install_demo_content(): string {
    $count = 0;

    /* ── Product Categories ──────────────────────────────────────── */
    $categories = [
        'Silver Idols'        => 'silver-idols',
        'Pooja Items'         => 'pooja-items',
        'Silver Gifts'        => 'silver-gifts',
        'Religious Artifacts' => 'religious-artifacts',
        'Decorative Silver'   => 'decorative-silver',
        'Customised Silver'   => 'customised-silver',
    ];
    $cat_ids = [];
    foreach ( $categories as $name => $slug ) {
        $term = wp_insert_term( $name, 'rsa_product_cat', [ 'slug' => $slug ] );
        $cat_ids[ $slug ] = is_wp_error( $term ) ? ( $term->error_data['term_exists'] ?? 0 ) : $term['term_id'];
    }

    /* ── Products ────────────────────────────────────────────────── */
    $products = rsa_demo_products_data();
    foreach ( $products as $product ) {
        $id = wp_insert_post( [
            'post_type'    => 'rsa_product',
            'post_title'   => $product['title'],
            'post_content' => $product['content'],
            'post_excerpt' => $product['excerpt'],
            'post_status'  => 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            wp_set_post_terms( $id, [ $cat_ids[ $product['cat'] ] ?? 0 ], 'rsa_product_cat' );
            update_field( 'rsa_product_short_desc',     $product['excerpt'],      $id );
            update_field( 'rsa_product_badge',          $product['badge'] ?? '',  $id );
            update_field( 'rsa_product_purity',         '925 Sterling Silver',    $id );
            update_field( 'rsa_product_customizable',   1,                        $id );
            update_field( 'rsa_product_cta_type',       'whatsapp',               $id );
            update_field( 'rsa_product_cta_text',       'Enquire Now',            $id );
            $features_raw = $product['features'] ?? [];
            $features = array_map( fn($f) => [ 'feature' => $f ], $features_raw );
            update_field( 'rsa_product_features', $features, $id );
            $count++;
        }
    }

    /* ── Collections ─────────────────────────────────────────────── */
    $collections = [
        [ 'title' => 'Navratri Special Collection',      'excerpt' => 'Sacred silver idols for the festival of nine nights.' ],
        [ 'title' => 'Wedding & Trousseau Silver',        'excerpt' => 'Elegant silver gifts for the most precious occasion.' ],
        [ 'title' => 'Corporate Gifting Solutions',       'excerpt' => 'Premium branded silver gifts for corporate clients.' ],
        [ 'title' => 'Housewarming & Pooja Essentials',  'excerpt' => 'Complete silver sets for your new home blessing.' ],
        [ 'title' => 'Festival Limited Editions',         'excerpt' => 'Exclusive silver pieces crafted for festive seasons.' ],
    ];
    foreach ( $collections as $col ) {
        $id = wp_insert_post( [
            'post_type'    => 'rsa_collection',
            'post_title'   => $col['title'],
            'post_excerpt' => $col['excerpt'],
            'post_status'  => 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            update_field( 'rsa_col_highlight', $col['excerpt'], $id );
            $count++;
        }
    }

    /* ── Testimonials ────────────────────────────────────────────── */
    $testimonials = rsa_demo_testimonials();
    foreach ( $testimonials as $t ) {
        $id = wp_insert_post( [
            'post_type'    => 'rsa_testimonial',
            'post_title'   => $t['author'],
            'post_content' => $t['text'],
            'post_status'  => 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            update_field( 'rsa_testi_author',   $t['author'],   $id );
            update_field( 'rsa_testi_location', $t['location'], $id );
            update_field( 'rsa_testi_rating',   $t['rating'],   $id );
            update_field( 'rsa_testi_product',  $t['product'],  $id );
            $count++;
        }
    }

    /* ── FAQs ────────────────────────────────────────────────────── */
    $faqs = rsa_demo_faqs();
    foreach ( $faqs as $i => $faq ) {
        $id = wp_insert_post( [
            'post_type'    => 'rsa_faq',
            'post_title'   => $faq['q'],
            'post_content' => $faq['a'],
            'post_status'  => 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            update_field( 'rsa_faq_order', ( $i + 1 ) * 10, $id );
            $count++;
        }
    }

    /* ── Team Members ────────────────────────────────────────────── */
    $team = [
        [ 'name' => 'Ramesh Kumar Sharma',   'role' => 'Master Silversmith',          'exp' => '35+ years', 'spec' => 'Divine Idol Crafting' ],
        [ 'name' => 'Suresh Lal Verma',      'role' => 'Chief Engraving Artisan',      'exp' => '28+ years', 'spec' => 'Filigree & Engraving' ],
        [ 'name' => 'Priya Sharma',          'role' => 'Design Director',              'exp' => '15+ years', 'spec' => 'Custom Commissions' ],
        [ 'name' => 'Vikram Singh Rathore',  'role' => 'Quality & Hallmarking Expert', 'exp' => '20+ years', 'spec' => 'Silver Purity Testing' ],
    ];
    foreach ( $team as $i => $member ) {
        $id = wp_insert_post( [
            'post_type'  => 'rsa_team',
            'post_title' => $member['name'],
            'post_status'=> 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            update_field( 'rsa_team_designation', $member['role'], $id );
            update_field( 'rsa_team_experience',  $member['exp'],  $id );
            update_field( 'rsa_team_speciality',  $member['spec'], $id );
            update_field( 'rsa_team_order',       ( $i + 1 ) * 10,$id );
            $count++;
        }
    }

    /* ── Blog Posts ──────────────────────────────────────────────── */
    $posts = [
        [ 'title' => 'How to Care for Your Sterling Silver Idols',                'content' => 'Sterling silver, while incredibly beautiful, requires proper care to maintain its lustrous finish. Here are our expert tips for keeping your silver idols pristine for generations...<br><br>1. <strong>Regular Polishing</strong>: Use a soft, lint-free cloth to gently buff your silver pieces weekly.<br>2. <strong>Avoid Humidity</strong>: Store silver in a cool, dry place away from moisture.<br>3. <strong>Use Silver Cloth</strong>: Wrap pieces in anti-tarnish silver cloth when not in use.<br>4. <strong>Avoid Chemicals</strong>: Keep silver away from perfumes, lotions, and household chemicals.' ],
        [ 'title' => 'The Sacred Art of Silver Idol Making in Rajasthan',          'content' => 'Rajasthan has been the heartland of silver craftsmanship for over 500 years. The traditional techniques passed down through generations of artisan families represent one of India\'s most precious cultural heritages...<br><br>The process begins with sourcing pure 925 sterling silver, which is then hand-beaten into sheets by master silversmiths. Each idol undergoes multiple stages of shaping, detailing, and finishing before receiving its BIS hallmark certification.' ],
        [ 'title' => 'Choosing the Perfect Silver Gift for a Wedding',             'content' => 'Silver gifts have been a cherished tradition in Indian weddings for centuries. The right silver piece not only carries aesthetic beauty but also symbolic significance for the couple beginning their new life together...<br><br>Our curated wedding collection includes silver photo frames, decorative thalis, ganesh idols, and bespoke name plates — each customisable with the couple\'s names and wedding date.' ],
        [ 'title' => 'Why 925 Sterling Silver is the Gold Standard for Puja Items', 'content' => 'When it comes to religious artifacts and puja items, the purity of silver matters deeply. 925 Sterling Silver, also known as "fine silver," contains 92.5% pure silver and is the internationally recognised standard for premium silverware...<br><br>All our products carry the BIS (Bureau of Indian Standards) hallmark, your assurance of authentic 925 sterling silver. This certification ensures your puja items and family heirlooms maintain their value and sanctity for generations.' ],
    ];
    foreach ( $posts as $post ) {
        wp_insert_post( [
            'post_type'    => 'post',
            'post_title'   => $post['title'],
            'post_content' => $post['content'],
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id(),
        ] );
        $count++;
    }

    /* ── Pages ───────────────────────────────────────────────────── */
    $pages = [
        [ 'title' => 'Home',        'slug' => '',        'content' => '<!-- wp:rudraksh/hero-banner {"heading":"Exquisite Silver Art, Crafted for Eternity","align":"full"} /-->' ],
        [ 'title' => 'About Us',    'slug' => 'about',   'content' => '<!-- wp:rudraksh/about-section {"align":"wide"} /-->' ],
        [ 'title' => 'Products',    'slug' => 'products','content' => '<!-- wp:rudraksh/product-showcase {"postsPerPage":12,"align":"full"} /-->' ],
        [ 'title' => 'Gallery',     'slug' => 'gallery', 'content' => '<!-- wp:rudraksh/gallery-masonry {"align":"full"} /-->' ],
        [ 'title' => 'Testimonials','slug' => 'testimonials','content' => '<!-- wp:rudraksh/testimonial-slider {"postsPerPage":20,"align":"full"} /-->' ],
        [ 'title' => 'FAQ',         'slug' => 'faq',     'content' => '<!-- wp:rudraksh/faq-accordion {"align":"wide"} /-->' ],
        [ 'title' => 'Contact',     'slug' => 'contact', 'content' => '<!-- wp:rudraksh/inquiry-form {"sectionTitle":"Get In Touch","align":"full"} /-->' ],
    ];

    $home_id = null;
    foreach ( $pages as $page ) {
        $exists = get_page_by_path( $page['slug'] ?: 'home' );
        if ( $exists ) continue;
        $id = wp_insert_post( [
            'post_type'    => 'page',
            'post_title'   => $page['title'],
            'post_name'    => $page['slug'] ?: 'home',
            'post_content' => $page['content'],
            'post_status'  => 'publish',
        ] );
        if ( ! is_wp_error( $id ) ) {
            if ( $page['slug'] === '' ) $home_id = $id;
            $count++;
        }
    }

    if ( $home_id ) {
        update_option( 'page_on_front', $home_id );
        update_option( 'show_on_front', 'page' );
    }

    /* ── ACF Options placeholders ────────────────────────────────── */
    update_field( 'rsa_site_tagline',    'Crafted in Silver, Blessed in Gold',    'option' );
    update_field( 'rsa_phone_number',    '+91 94576 25911',                       'option' );
    update_field( 'rsa_whatsapp_number', '919457625911',                          'option' );
    update_field( 'rsa_email_address',   'info@rudrakshsilverart.com',            'option' );
    update_field( 'rsa_city',            'Jaipur',                               'option' );
    update_field( 'rsa_state',           'Rajasthan',                            'option' );
    update_field( 'rsa_office_address',  'Krishna puram near Birla Mandir, Vrindhavan Road, Mathura 281003', 'option' );
    update_field( 'rsa_business_hours',  "Monday – Saturday: 10:00 AM – 7:00 PM\nSunday: Closed", 'option' );
    update_field( 'rsa_enable_loader',   1, 'option' );
    update_field( 'rsa_primary_color',   '#d4a843', 'option' );
    update_field( 'rsa_secondary_color', '#2b2118', 'option' );
    update_field( 'rsa_heading_font',    'Cormorant Garamond', 'option' );
    update_field( 'rsa_body_font',       'Jost', 'option' );

    /* ── Menus ───────────────────────────────────────────────────── */
    $menu_id = wp_create_nav_menu( 'Primary Menu' );
    if ( ! is_wp_error( $menu_id ) ) {
        $menu_items = [
            [ 'Home', home_url('/') ],
            [ 'About', home_url('/about') ],
            [ 'Products', home_url('/products') ],
            [ 'Gallery', home_url('/gallery') ],
            [ 'Testimonials', home_url('/testimonials') ],
            [ 'Contact', home_url('/#contact') ],
        ];
        foreach ( $menu_items as [ $title, $url ] ) {
            wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish' ] );
        }
        $locations = get_theme_mod( 'nav_menu_locations', [] );
        $locations['primary'] = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }

    /* ── Flush rewrite rules ─────────────────────────────────────── */
    flush_rewrite_rules();

    return sprintf( __( 'Demo content installed successfully! Created %d items. Visit the front-end to see your site.', 'rudraksh-silver-art' ), $count );
}

/* ── Demo Data Definitions ───────────────────────────────────────── */

function rsa_demo_products_data(): array {
    return [
        /* Silver Idols */
        [ 'title' => 'Ganesha Silver Idol — 6 Inch', 'cat' => 'silver-idols', 'badge' => 'Bestseller',
          'excerpt' => 'Exquisite hand-carved Ganesha in 925 sterling silver with antique finish. Perfect for home temple and gifting.',
          'content' => '<p>This majestic Ganesha idol is handcrafted by our master silversmiths using traditional Rajasthani techniques. Each detail — from the ornate crown to the delicate trunk curl — is meticulously hand-finished.</p>',
          'features' => ['925 BIS Hallmarked Sterling Silver','Hand-carved antique finish','Measures 6 inches in height','Comes in premium velvet-lined box','Certificate of authenticity included'] ],
        [ 'title' => 'Lakshmi Silver Idol — 8 Inch',  'cat' => 'silver-idols', 'badge' => 'Premium',
          'excerpt' => 'Divine Goddess Lakshmi in pure silver, showered in blessings of prosperity. Ideal for Diwali and housewarming.',
          'content' => '<p>Our Lakshmi idol captures the divine grace of the goddess of wealth and prosperity. Hand-embossed gold gilding on the lotus adds a luxurious contrast to the pure silver body.</p>',
          'features' => ['925 Sterling Silver with gold gilding','8-inch standing figure','Hand-embossed lotus detailing','Gift-ready premium packaging','Free engraving available'] ],
        [ 'title' => 'Radha Krishna Silver Murti',    'cat' => 'silver-idols', 'badge' => '',
          'excerpt' => 'A divine pair — Radha and Krishna in eternal embrace, crafted in 925 silver with meticulous attention to detail.',
          'content' => '<p>This iconic Radha-Krishna murti represents divine love and devotion. Our artisans spend over 40 hours crafting each pair, ensuring every detail from jewellery to expressions is perfection.</p>',
          'features' => ['Pair set — Radha and Krishna','925 Sterling Silver','40+ hours of artisan crafting','Available in 4-inch and 6-inch sizes','Custom inscription on base available'] ],
        [ 'title' => 'Shiv Pariwar Silver Murti',     'cat' => 'silver-idols',  'badge' => 'Limited',
          'excerpt' => 'Lord Shiva with Parvati, Ganesha and Kartikeya — the complete divine family in one masterpiece.',
          'content' => '<p>A rare masterpiece depicting the entire Shiv Pariwar — Lord Shiva, Goddess Parvati, Ganesha, and Kartikeya — on a single ornate throne. This collector\'s piece takes our artisans 80+ hours to create.</p>',
          'features' => ['Complete Shiv Pariwar group','925 Sterling Silver','80+ hours crafting time','12-inch wide masterpiece','Collector\'s certificate included'] ],
        [ 'title' => 'Durga Mata Silver Idol',         'cat' => 'silver-idols', 'badge' => '',
          'excerpt' => 'Goddess Durga in her triumphant form, silver-crafted with 10 arms and lion mount.',
          'content' => '<p>Crafted for Navratri and year-round worship, this Durga idol features all 10 divine arms with their sacred weapons, riding her lion mount.</p>',
          'features' => ['10-armed Durga with lion mount','925 Sterling Silver','Navratri special design','Available in 4, 6, and 8-inch','Custom nameplates available'] ],

        /* Pooja Items */
        [ 'title' => 'Silver Pooja Thali Set',         'cat' => 'pooja-items',  'badge' => 'Popular',
          'excerpt' => 'Complete pooja thali set with ghee lamp, incense holder, bell, and kalash — all in 925 silver.',
          'content' => '<p>A complete, curated pooja thali set perfect for daily worship or as a premium gift. Each piece is engraved with traditional motifs and comes in a matching silver-finished tray.</p>',
          'features' => ['7-piece complete set','Ghee diya, incense holder, bell, kalash','925 Sterling Silver','Engraved traditional motifs','Velvet-lined presentation box'] ],
        [ 'title' => 'Paanchpatra Aarti Set',           'cat' => 'pooja-items',  'badge' => '',
          'excerpt' => 'Traditional Paanchpatra with uddhav (spoon), plate, and Aarti lamp in pure silver.',
          'content' => '<p>Our Paanchpatra set is made using traditional forms used in Vedic rituals. Each piece is functional and beautiful, designed for daily puja.</p>',
          'features' => ['Paanchpatra, uddhav, plate, diya','925 Sterling Silver','Traditional Vedic forms','Customisable engravings','Perfect for gifting or personal use'] ],
        [ 'title' => 'Silver Kalash with Mango Leaves', 'cat' => 'pooja-items',  'badge' => '',
          'excerpt' => 'Auspicious silver kalash with coconut and mango leaves — an essential for all Hindu ceremonies.',
          'content' => '<p>This traditional silver kalash is an essential component of every Hindu puja, grihapravesh, and festive ceremony. Crafted with precise geometric patterns.</p>',
          'features' => ['Kalash with lid, coconut & leaves','925 Sterling Silver','Ceremonial grade quality','Available in small, medium, large','Free name engraving on request'] ],
        [ 'title' => 'Diya Set of 12 — Sterling Silver', 'cat' => 'pooja-items', 'badge' => 'Diwali',
          'excerpt' => 'Set of 12 matching silver diyas for Diwali and festive illumination. Each hand-finished with floral motifs.',
          'content' => '<p>Illuminate your home with the warm glow of pure silver diyas. This set of 12 matching diyas features hand-engraved floral motifs on each piece.</p>',
          'features' => ['Set of 12 matching diyas','925 Sterling Silver','Hand-engraved floral motifs','Gift-boxed set','Perfect Diwali gift'] ],
        [ 'title' => 'Silver Incense Stick Holder',      'cat' => 'pooja-items', 'badge' => '',
          'excerpt' => 'Ornate silver agarbatti holder with traditional peacock design. Functional and beautiful.',
          'content' => '<p>Our agarbatti holder features a stunning peacock design — a traditional motif synonymous with Indian culture and spirituality.</p>',
          'features' => ['Peacock design incense holder','925 Sterling Silver','Holds up to 5 incense sticks','Ash collection tray','Easy to clean and maintain'] ],

        /* Silver Gifts */
        [ 'title' => 'Silver Photo Frame — 5x7',        'cat' => 'silver-gifts', 'badge' => 'Bestseller',
          'excerpt' => 'Ornate sterling silver photo frame with hand-embossed floral border. Perfect for weddings and anniversaries.',
          'content' => '<p>Preserve your most precious memories in a frame worthy of their value. Our silver photo frame features an elaborate hand-embossed floral border.</p>',
          'features' => ['5x7 inch photo size','925 Sterling Silver frame','Hand-embossed floral border','Velvet backing with stand','Name & date engraving available'] ],
        [ 'title' => 'Silver Plated Business Card Holder','cat' => 'silver-gifts', 'badge' => 'Corporate',
          'excerpt' => 'Premium silver business card holder — the ultimate corporate gift for executives.',
          'content' => '<p>Make a lasting impression with our sterling silver business card holder. Engrave it with the recipient\'s name, designation, or company logo for a truly personalised corporate gift.</p>',
          'features' => ['Holds 20+ business cards','925 Sterling Silver','Logo or name engraving','Premium gift box','Bulk pricing available'] ],
        [ 'title' => 'Silver Coin — Lord Ganesha 100g',  'cat' => 'silver-gifts', 'badge' => 'Investment',
          'excerpt' => '100 gram pure silver coin with Lord Ganesha on obverse. BIS hallmarked investment-grade silver.',
          'content' => '<p>Our 100g Ganesha silver coin is both a spiritually significant gift and a sound investment. BIS hallmarked for authenticity and purity.</p>',
          'features' => ['100 gram fine silver','BIS Hallmarked 999 pure','Lord Ganesha design','Comes with assay certificate','Collectible investment piece'] ],
        [ 'title' => 'Silver Wine Glasses — Set of 2',   'cat' => 'silver-gifts', 'badge' => 'Luxury',
          'excerpt' => 'Handcrafted silver wine glasses in traditional Rajasthani style. A luxury wedding or anniversary gift.',
          'content' => '<p>These stunning silver wine glasses are crafted using traditional Rajasthani techniques. The intricate hand-engraved patterns make each glass a work of art.</p>',
          'features' => ['Set of 2 matching glasses','925 Sterling Silver','Hand-engraved patterns','Food-safe for drinking','Comes in luxury presentation box'] ],
        [ 'title' => 'Silver Baby Rattle & Bracelet Gift Set','cat' => 'silver-gifts', 'badge' => 'Baby Gift',
          'excerpt' => 'Auspicious silver baby gift set with traditional rattle and nazariya bracelet.',
          'content' => '<p>Welcome a new life with the blessing of silver. Our baby gift set features a hand-crafted silver rattle and a traditional nazariya bracelet — an auspicious gift for newborns.</p>',
          'features' => ['Silver rattle & nazariya set','925 Sterling Silver','Safe for infants','Engraving available','Gift box with ribbon'] ],

        /* Religious Artifacts */
        [ 'title' => 'Silver Temple Chariot (Rath)',      'cat' => 'religious-artifacts', 'badge' => 'Exclusive',
          'excerpt' => 'Miniature silver temple chariot — an extraordinary collector\'s piece and devotional artifact.',
          'content' => '<p>Our miniature temple chariot is an extraordinary collector\'s piece that replicates the grand raths of Indian temples. Each wheel, axle, and ornamental detail is hand-crafted.</p>',
          'features' => ['Detailed temple chariot replica','925 Sterling Silver','60+ hours of crafting','Rotating wheels','Certificate of authenticity'] ],
        [ 'title' => 'Silver Singhasan (Throne)',          'cat' => 'religious-artifacts', 'badge' => '',
          'excerpt' => 'Ornate silver throne for placing idols, featuring peacock and floral motifs.',
          'content' => '<p>Our silver singhasan provides a worthy throne for your cherished idols. Featuring elaborate peacock motifs and lotus-petal base, it elevates any home temple.</p>',
          'features' => ['Ornate peacock & floral motifs','925 Sterling Silver','Available in multiple sizes','Fits most 4-8 inch idols','Custom sizing available'] ],
        [ 'title' => 'Silver Chhat for Pooja Room',        'cat' => 'religious-artifacts', 'badge' => '',
          'excerpt' => 'Traditional silver chhat (canopy) for idol sanctuaries. Hand-carved with divine motifs.',
          'content' => '<p>A silver chhat is the crown jewel of any home temple. Our chhat features intricate hand-carved divine motifs and hangs perfectly over your idol shrine.</p>',
          'features' => ['Traditional canopy design','925 Sterling Silver','Hand-carved divine motifs','Multiple sizes available','Custom order available'] ],
        [ 'title' => 'Navgrah Silver Set',                 'cat' => 'religious-artifacts', 'badge' => 'Complete',
          'excerpt' => 'Complete set of 9 Navgrah silver idols for Vedic astrology puja and blessings.',
          'content' => '<p>The nine planetary deities are essential for Vedic ceremonies. Our Navgrah set includes all nine figures with their distinctive features and attributes faithfully reproduced in silver.</p>',
          'features' => ['Complete set of 9 idols','925 Sterling Silver','All 9 planetary deities','Matching presentation set','Puja guide included'] ],
        [ 'title' => 'Silver Shreeyantra',                  'cat' => 'religious-artifacts', 'badge' => 'Sacred',
          'excerpt' => 'Sacred Shreeyantra engraved on pure silver plate — the cosmic diagram for prosperity and harmony.',
          'content' => '<p>The Shreeyantra is one of the most powerful and sacred geometric diagrams in Hindu philosophy. Our silver Shreeyantra is precisely engraved according to Vedic measurements.</p>',
          'features' => ['Precisely engraved Shreeyantra','999 Fine Silver plate','Vedic measurements','Energised and certified','Gold plating option available'] ],

        /* Decorative Silver */
        [ 'title' => 'Silver Elephant Pair — Showpiece',  'cat' => 'decorative-silver', 'badge' => 'Bestseller',
          'excerpt' => 'Auspicious silver elephant pair with howdah for home décor and gifting.',
          'content' => '<p>Elephants symbolise good luck, wisdom, and prosperity. Our silver elephant pair features elaborate howdahs (seat covers) and is a stunning showpiece for any home.</p>',
          'features' => ['Pair of auspicious elephants','925 Sterling Silver','Detailed howdah ornamentation','8 inches tall','Luck and prosperity symbol'] ],
        [ 'title' => 'Silver Decorative Peacock',          'cat' => 'decorative-silver', 'badge' => '',
          'excerpt' => 'Stunning silver peacock with spread tail feathers — a statement decorative piece for homes.',
          'content' => '<p>Our silver peacock is a show-stopping decorative piece. The spread tail feathers are individually crafted and the natural iridescence of silver gives each feather unique character.</p>',
          'features' => ['Spread-tail peacock figurine','925 Sterling Silver','Individually crafted feathers','14 inches wide display piece','Can be wall-mounted or tabletop'] ],
        [ 'title' => 'Silver Lotus Vase',                   'cat' => 'decorative-silver', 'badge' => '',
          'excerpt' => 'Hand-hammered silver lotus vase — a fusion of art and function.',
          'content' => '<p>Inspired by the sacred lotus, this hand-hammered silver vase is both a functional flower vase and a work of art. The hammered texture creates beautiful light reflections.</p>',
          'features' => ['Hand-hammered silver finish','925 Sterling Silver','Lotus petal design','12 inches tall','For fresh or artificial flowers'] ],
        [ 'title' => 'Silver Tree of Life — Wall Art',      'cat' => 'decorative-silver', 'badge' => 'Popular',
          'excerpt' => 'Intricate silver wire Tree of Life wall art — a meaningful and beautiful home décor piece.',
          'content' => '<p>The Tree of Life is a universal symbol of growth, strength, and family. Our silver wire sculpture creates a stunning 3D wall art piece that catches light beautifully.</p>',
          'features' => ['3D silver wire sculpture','925 Sterling Silver wire','18x24 inch panel','Wall-mount hardware included','Custom family name available'] ],

        /* Customised Silver */
        [ 'title' => 'Custom Nameplate — Sterling Silver',  'cat' => 'customised-silver', 'badge' => 'Custom',
          'excerpt' => 'Premium silver nameplate with your name or family name in your choice of script.',
          'content' => '<p>Make your home uniquely yours with a custom silver nameplate. Choose your name, family name, or house name in English, Hindi, or any regional script.</p>',
          'features' => ['Custom name or family name','925 Sterling Silver','Choice of script','Multiple font options','Delivery in 7-10 days'] ],
        [ 'title' => 'Custom Silver Trophy',                 'cat' => 'customised-silver', 'badge' => 'Corporate',
          'excerpt' => 'Premium handcrafted silver trophy customised with your logo and recipient details.',
          'content' => '<p>Our silver trophies are used by leading corporations and sports organisations across India. Each trophy is custom-designed and hand-crafted to your exact specifications.</p>',
          'features' => ['Fully custom design','925 Sterling Silver','Logo engraving','Base personalisation','Bulk discounts available'] ],
        [ 'title' => 'Silver Jewellery Box with Mirror',     'cat' => 'customised-silver', 'badge' => 'Premium',
          'excerpt' => 'Ornate silver jewellery box with interior mirror and velvet lining — the ultimate vanity gift.',
          'content' => '<p>Store your precious jewellery in a box as beautiful as its contents. Our silver jewellery box features intricate exterior carving, an interior mirror, and red velvet lining.</p>',
          'features' => ['Ornate carved exterior','925 Sterling Silver','Interior mirror & red velvet','Multiple compartments','Name engraving on lid'] ],
        [ 'title' => 'Custom Silver Gift Set for Beginners', 'cat' => 'customised-silver', 'badge' => '',
          'excerpt' => 'Create your own personalised silver gift set — choose 3 items from our range.',
          'content' => '<p>Not sure which silver gift to choose? Create your own curated gift set! Choose any 3 items from our pooja items, decorative pieces, or small idols range.</p>',
          'features' => ['Choose any 3 items','925 Sterling Silver','Custom gift packaging','Personalised message card','Free delivery pan India'] ],
        [ 'title' => 'Bespoke Silver Art Commission',        'cat' => 'customised-silver', 'badge' => 'Exclusive',
          'excerpt' => 'Commission a completely unique silver creation — your idea, our craftsmanship.',
          'content' => '<p>Have a unique vision for a silver creation? Our master artisans can bring any idea to life. From family crests to architectural models, we\'ve crafted it all in silver.</p>',
          'features' => ['100% custom creation','925 Sterling Silver','Design consultation included','3D sketch approval','Lead time: 3-6 weeks'] ],
    ];
}

function rsa_demo_testimonials(): array {
    return [
        [ 'author' => 'Anjali Mehta',       'location' => 'Mumbai, Maharashtra',  'rating' => '5', 'product' => 'Ganesha Silver Idol',             'text' => 'Absolutely stunning craftsmanship! The Ganesha idol I ordered for my home temple exceeded all expectations. The detailing is extraordinary — you can see the love and skill in every curve. Will definitely order more.' ],
        [ 'author' => 'Rajesh Agarwal',     'location' => 'Delhi',                'rating' => '5', 'product' => 'Silver Pooja Thali Set',          'text' => 'Gifted this pooja thali set to my parents for their anniversary. They were moved to tears — it\'s truly a heirloom-quality piece. The packaging was also exquisite. Rudraksh Silver Art deserves every accolade.' ],
        [ 'author' => 'Priya Krishnamurthy','location' => 'Bengaluru, Karnataka',  'rating' => '5', 'product' => 'Lakshmi Silver Idol',             'text' => 'I ordered the Lakshmi idol for Diwali and it arrived beautifully packed. The gold gilding on the lotus is breathtaking. My family and guests are amazed. This is genuine artisanship you rarely find today.' ],
        [ 'author' => 'Vivek Sharma',       'location' => 'Jaipur, Rajasthan',    'rating' => '5', 'product' => 'Custom Silver Trophy',            'text' => 'We commissioned 50 custom silver trophies for our annual awards ceremony. The team was professional, kept us updated through every step, and delivered on time. The trophies were a huge hit with our award winners.' ],
        [ 'author' => 'Sunita Patel',       'location' => 'Ahmedabad, Gujarat',   'rating' => '5', 'product' => 'Silver Photo Frame',              'text' => 'The silver photo frame I ordered for my daughter\'s wedding is simply magnificent. The engraving of their names and wedding date is so precise and elegant. A piece they will cherish forever.' ],
        [ 'author' => 'Dr. Amit Khanna',    'location' => 'Chandigarh, Punjab',   'rating' => '5', 'product' => 'Radha Krishna Murti',             'text' => 'As a serious collector of silver art, I can say Rudraksh Silver Art stands in a class of its own. The Radha-Krishna murti has expressions so lifelike, it\'s almost spiritual to look at. Masterful work.' ],
        [ 'author' => 'Meena Iyer',         'location' => 'Chennai, Tamil Nadu',  'rating' => '5', 'product' => 'Silver Baby Gift Set',            'text' => 'Gifted the baby silver set to my nephew at his naming ceremony. Every guest asked where we got it! The rattle is so beautifully made, it\'s being kept as a keepsake rather than used. Wonderful.' ],
        [ 'author' => 'Harish Gupta',       'location' => 'Lucknow, Uttar Pradesh','rating' => '5','product' => 'Silver Tree of Life Wall Art',    'text' => 'The Tree of Life wall art is the centrepiece of our living room. Everyone who visits asks about it. The quality and finish are outstanding — worth every rupee and more.' ],
        [ 'author' => 'Nalini Reddy',       'location' => 'Hyderabad, Telangana', 'rating' => '5', 'product' => 'Silver Elephant Pair',           'text' => 'Absolutely love the silver elephant pair! They look royal on our mantelpiece. My family believes they bring prosperity and good luck — and since they arrived, things have only been going up!' ],
        [ 'author' => 'Sanjay Kapoor',      'location' => 'Pune, Maharashtra',    'rating' => '5', 'product' => 'Bespoke Silver Art Commission',   'text' => 'I commissioned a custom silver sculpture of our family home as a gift for my parents\' 50th anniversary. The team at Rudraksh Silver Art went above and beyond — the final piece made my parents cry with joy.' ],
    ];
}

function rsa_demo_faqs(): array {
    return [
        [ 'q' => 'What is 925 Sterling Silver and why does it matter?',
          'a' => '925 Sterling Silver contains 92.5% pure silver and 7.5% other metals (usually copper) for strength. It is the international standard for quality silver jewellery and artifacts. All our products are 925 Sterling Silver, BIS Hallmarked for your assurance of purity.' ],
        [ 'q' => 'What is BIS Hallmarking and do your products carry it?',
          'a' => 'BIS (Bureau of Indian Standards) Hallmarking is a quality certification system in India for precious metals. A BIS hallmark guarantees the purity of silver or gold. Yes, all our silver products carry BIS Hallmarking — your guarantee of 925 Sterling Silver quality.' ],
        [ 'q' => 'Do you offer customisation and personalisation?',
          'a' => 'Yes, 100% of our products are available for customisation. You can personalise with names, dates, inscriptions, custom designs, or even commission completely unique pieces. Contact us with your requirements and we\'ll create a design sketch for your approval before crafting begins.' ],
        [ 'q' => 'How long does it take to deliver a customised order?',
          'a' => 'Standard catalogue items ship within 3-5 business days. Customised items with engravings take 5-7 business days. Fully custom-commissioned pieces take 3-6 weeks depending on complexity. We keep you updated at every stage.' ],
        [ 'q' => 'Do you ship across India? What about international shipping?',
          'a' => 'We ship to all cities and towns across India with free insured delivery on orders above ₹5,000. For international shipping to the UAE, USA, UK, Canada, and other countries, we offer competitive rates. Contact us for international shipping quotes.' ],
        [ 'q' => 'How do I care for my sterling silver items?',
          'a' => 'To keep your silver lustrous: (1) Polish gently with a soft silver cloth, (2) Store in anti-tarnish bags or cloth when not in use, (3) Keep away from perfumes, chemicals, and moisture, (4) Use professional silver cleaner for deeper cleaning. Avoid rubber bands or plastic bags for storage as they accelerate tarnishing.' ],
        [ 'q' => 'What is your return and refund policy?',
          'a' => 'We stand behind every piece we create. If you\'re not satisfied with a catalogue item, we offer a 30-day return policy for unused items in original packaging. For customised/personalised items, we offer a craftsmanship guarantee — if there\'s any defect in workmanship, we\'ll remake it at no charge.' ],
        [ 'q' => 'Can I visit your workshop in Jaipur?',
          'a' => 'Absolutely! We welcome visitors to our showroom and workshop in Johari Bazaar, Jaipur — the heart of Rajasthan\'s silver crafting heritage. You can see our artisans at work, browse our complete collection, and place orders in person. Please call ahead to schedule a workshop tour.' ],
        [ 'q' => 'Do you offer bulk/corporate orders and discounts?',
          'a' => 'Yes, we specialise in corporate and bulk orders. We\'ve fulfilled orders for leading Indian corporations, government departments, and luxury hotels. Corporate orders of 10+ pieces receive special pricing. We can also create custom pieces with your logo or brand elements. Contact us for a corporate pricing quote.' ],
        [ 'q' => 'How do I place an order?',
          'a' => 'You can enquire via our website form, WhatsApp us directly, call us, or email us. We\'ll send you detailed product information, customisation options, and pricing. Payment is accepted via bank transfer, UPI, or cheque. We begin crafting only after payment confirmation.' ],
        [ 'q' => 'Are your products genuine antique silver or newly crafted?',
          'a' => 'All our products are newly handcrafted using traditional methods — not antiques. We use an "antique finish" technique that gives silver a warm, aged appearance without being an actual antique. This allows us to guarantee the silver purity and craftsmanship quality of every piece.' ],
        [ 'q' => 'What is the minimum order for a custom design?',
          'a' => 'For personalised catalogue items (engravings, inscriptions), there\'s no minimum — single pieces welcome. For fully custom designs or corporate logo pieces, the minimum order is typically 10 pieces. However, we do accept single-piece commissions for exceptional one-of-a-kind pieces at a premium.' ],
        [ 'q' => 'Do you provide a certificate of authenticity?',
          'a' => 'Yes, every order comes with a Certificate of Authenticity from Rudraksh Silver Art confirming the silver purity (925 sterling), the artisan who crafted the piece, and the date of creation. This certificate is especially important for collector\'s pieces and investment-grade silver coins.' ],
        [ 'q' => 'Can silver be repaired or re-polished if damaged?',
          'a' => 'Yes, silver is one of the most repairable precious metals. We offer repair and re-polishing services for any silver item — not just pieces purchased from us. Bring your item to our Jaipur showroom or ship it to us. We\'ll assess the damage and provide a repair quote before proceeding.' ],
        [ 'q' => 'What payment methods do you accept?',
          'a' => 'We accept all major payment methods: NEFT/RTGS bank transfer, UPI (GPay, PhonePe, Paytm), cheque (for local customers), and cash for in-store purchases. International customers can pay via wire transfer or Western Union. Full payment is required before production begins for custom orders.' ],
    ];
}
