<?php
/*
	Template Name: Home Page
*/
get_header();
?>

<div class="sp sp-page" data-screen-label="Home">

	<?php /* ── HERO ─────────────────────────────────────────────────── */ ?>
	<?php
		$hero_eyebrow   = sp_home_hero( 'eyebrow',   'Bistro &middot; Bakery &middot; Est. 2024' );
		$hero_headline  = sp_home_hero( 'headline',  'Pastries by day,<br/><em>petit d&icirc;ner</em> by night.' );
		$hero_body      = sp_home_hero( 'body',      'Small-batch tarts, sourdough, and slow-cooked bistro plates from the corner of Broadway and 11th. Made in Columbus, Georgia &mdash; served the French way.' );
		$hero_btn1_text = sp_home_hero( 'btn1_text', 'Shop the Bakery' );
		$hero_btn1_link = sp_home_hero( 'btn1_link', '#' );
		$hero_btn2_text = sp_home_hero( 'btn2_text', 'Reserve a Table' );
		$hero_btn2_link = sp_home_hero( 'btn2_link', '#' );
		$hero_btn1_classes = sp_home_hero( 'btn1_classes', 'sp-btn sp-btn--primary' );
		$hero_btn2_classes = sp_home_hero( 'btn2_classes', 'sp-btn sp-btn--ghost' );
		$hero_facts = get_post_meta( get_the_ID(), '_sp_home_hero_facts', true );
		if ( ! is_array( $hero_facts ) || empty( $hero_facts ) ) {
			$hero_facts = array(
				array( 'num' => '14',   'label' => 'Daily breads' ),
				array( 'num' => '32',   'label' => 'Pastry varieties' ),
				array( 'num' => '3718', 'label' => '2nd Ave, CGA' ),
			);
		}
		$hero_image    = sp_home_hero( 'image' );
		$hero_image_id = get_post_meta( get_the_ID(), '_sp_home_hero_image_id', true );
	?>
	<section class="sp-hero position-relative">
		<div class="container sp-hero__inner position-relative">
			<div class="row align-items-center g-5">
				<div class="col-12 col-md-6 order-2 order-md-1 wow sp-anim-up">
					<span class="sp-eyebrow"><?php echo wp_kses_post( $hero_eyebrow ); ?></span>
					<h1 class="sp-hero__title fw-normal mt-4"><?php echo wp_kses_post( $hero_headline ); ?></h1>
					<p class="sp-hero__body mt-4"><?php echo wp_kses_post( $hero_body ); ?></p>
					<div class="d-flex flex-wrap gap-3 mt-4">
						<?php if ( $hero_btn1_text ) : ?>
							<a href="<?php echo esc_url( $hero_btn1_link ?: '#' ); ?>" class="<?php echo esc_attr( $hero_btn1_classes ); ?>"><?php echo esc_html( $hero_btn1_text ); ?></a>
						<?php endif; ?>
						<?php if ( $hero_btn2_text ) : ?>
							<a href="<?php echo esc_url( $hero_btn2_link ?: '#' ); ?>" class="<?php echo esc_attr( $hero_btn2_classes ); ?>"><?php echo esc_html( $hero_btn2_text ); ?></a>
						<?php endif; ?>
					</div>
					<div class="sp-hero__facts d-flex flex-wrap mt-5 pt-4">
						<?php foreach ( $hero_facts as $fact ) :
							$num   = isset( $fact['num'] )   ? $fact['num']   : '';
							$label = isset( $fact['label'] ) ? $fact['label'] : '';
							if ( '' === $num && '' === $label ) continue; ?>
							<div>
								<div class="sp-script sp-hero__fact-num"><?php echo esc_html( $num ); ?></div>
								<div class="sp-eyebrow mt-1"><?php echo esc_html( $label ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="col-12 col-md-6 order-1 order-md-2 wow sp-anim-in" data-wow-delay="0.15s">
					<?php if ( $hero_image ) : ?>
						<?php $alt = $hero_image_id ? get_post_meta( $hero_image_id, '_wp_attachment_image_alt', true ) : ''; ?>
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="d-block w-100 h-auto rounded" />
					<?php else : ?>
						<div class="sp-photo sp-photo--brown sp-hero__placeholder rounded">
							<span class="sp-photo__label">Hero image placeholder</span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php /* ── MARQUEE / VALUE STRIP ──────────────────────────────────── */ ?>
	<?php
		$sp_marquee_rows = sp_home_group( '_sp_home_marquee_phrases', array(
			array( 'text' => 'Sourdough fired at 5am' ),
			array( 'text' => 'French butter, local cream' ),
			array( 'text' => 'Wine list curated weekly' ),
			array( 'text' => 'Saltcellar family of restaurants' ),
			array( 'text' => 'Open six days a week' ),
		) );
		$sp_marquee = array();
		foreach ( $sp_marquee_rows as $sp_row ) {
			$sp_txt = isset( $sp_row['text'] ) ? trim( $sp_row['text'] ) : '';
			if ( '' !== $sp_txt ) {
				$sp_marquee[] = $sp_txt;
			}
		}
		ob_start();
		foreach ( $sp_marquee as $sp_i => $sp_phrase ) :
			$tone = ( $sp_i % 2 === 0 ) ? 'sage' : 'pink'; ?>
			<span><?php echo esc_html( $sp_phrase ); ?></span>
			<span class="sp-marquee__star sp-marquee__star--<?php echo esc_attr( $tone ); ?>" aria-hidden="true">&#10022;</span>
		<?php endforeach;
		$sp_marquee_set = ob_get_clean();
	?>
	<section class="sp-marquee overflow-hidden py-3">
		<div class="sp-marquee__track">
			<div class="sp-marquee__inner d-flex align-items-center text-uppercase"><?php echo $sp_marquee_set; ?></div>
			<div class="sp-marquee__inner d-flex align-items-center text-uppercase" aria-hidden="true"><?php echo $sp_marquee_set; ?></div>
		</div>
	</section>

	<?php /* ── STORY STRIP ────────────────────────────────────────────── */ ?>
	<?php
		$story_eyebrow   = sp_home_meta( '_sp_home_story_eyebrow', 'Our Story' );
		$story_title     = sp_home_meta( '_sp_home_story_title', 'A bakery on a bicycle,<br/><em>now with a bistro attached.</em>' );
		$story_body      = sp_home_meta( '_sp_home_story_body', 'Sugarpeddler started in 2018 as a one-person operation &mdash; desserts delivered around downtown Columbus by bicycle. In 2024 we took over the dining room next door, hired a French-trained chef, and started baking bread at 5am. The bistro opens at lunch.' );
		$story_body2     = sp_home_meta( '_sp_home_story_body2', 'We&rsquo;re proud to be part of the same family as <strong>The Loft</strong>, <strong>Mabella Italian Steakhouse</strong>, and <strong>Saltcellar</strong>.' );
		$story_link_text = sp_home_meta( '_sp_home_story_link_text', 'Read the full story' );
		$story_link_url  = sp_home_meta( '_sp_home_story_link_url', '#' );
		$story_image     = sp_home_meta( '_sp_home_story_image' );
		$story_image_id  = get_post_meta( get_the_ID(), '_sp_home_story_image_id', true );
	?>
	<section class="sp-story position-relative wow sp-anim-up">
		<div class="container">
			<div class="row align-items-center g-5">
				<div class="col-12 col-md-6">
					<?php if ( $story_image ) : ?>
						<?php $story_alt = $story_image_id ? get_post_meta( $story_image_id, '_wp_attachment_image_alt', true ) : ''; ?>
						<img src="<?php echo esc_url( $story_image ); ?>" alt="<?php echo esc_attr( $story_alt ); ?>" class="d-block w-100 h-auto rounded sp-story__img" />
					<?php else : ?>
						<div class="sp-photo sp-photo--cream sp-story__img rounded">
							<span class="sp-photo__label">Story image &mdash; kitchen detail</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="col-12 col-md-6">
					<span class="sp-eyebrow"><?php echo wp_kses_post( $story_eyebrow ); ?></span>
					<h2 class="sp-story__title mt-3"><?php echo wp_kses_post( $story_title ); ?></h2>
					<p class="sp-story__body mt-4"><?php echo wp_kses_post( $story_body ); ?></p>
					<?php if ( $story_body2 ) : ?>
						<p class="sp-story__body mt-3"><?php echo wp_kses_post( $story_body2 ); ?></p>
					<?php endif; ?>
					<?php if ( $story_link_text ) : ?>
						<a href="<?php echo esc_url( $story_link_url ); ?>" class="sp-story__link d-inline-flex align-items-center text-uppercase mt-4 pb-2">
							<?php echo esc_html( $story_link_text ); ?>
							<svg width="18" height="10" viewBox="0 0 18 10" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M1 5h16m0 0L13 1m4 4l-4 4"/></svg>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php /* ── FEATURED PRODUCTS ──────────────────────────────────────── */ ?>
	<?php
		$products_eyebrow    = sp_home_meta( '_sp_home_products_eyebrow', 'From the bakery' );
		$products_title      = sp_home_meta( '_sp_home_products_title', 'This week&rsquo;s <em>petits plaisirs</em>' );
		$products_intro      = sp_home_meta( '_sp_home_products_intro', 'A rotating selection of what came out of the oven this morning. Pre-order by 4pm for next-day pickup.' );
		$products_btn_text   = sp_home_meta( '_sp_home_products_footer_btn_text', 'Shop all 84 items' );
		$products_btn_link   = sp_home_meta( '_sp_home_products_footer_btn_link', '' );
	?>
	<section class="sp-products position-relative">
		<div class="container">
			<div class="sp-section-head wow sp-anim-up">
				<div class="sp-divider"><span class="sp-eyebrow"><?php echo wp_kses_post( $products_eyebrow ); ?></span></div>
				<h2><?php echo wp_kses_post( $products_title ); ?></h2>
				<p class="sp-section-head__body mx-auto">
					<?php echo wp_kses_post( $products_intro ); ?>
				</p>
			</div>

			<div class="row g-4 mt-4">
				<?php
				/*
				 * Featured products — today's suggested menu, hand-picked from Toast.
				 * Title / description / price come straight from the Toast menu items
				 * ( 'guid' below is the Toast menu-item GUID ) and are hardcoded here so
				 * the homepage doesn't call the API on every load.
				 */
				$sp_products = array(
					array(
						'category'      => 'Soup',
						'name'          => 'Chicken Tortellini',
						'price'         => '$6',
						'old_price'     => '',
						'badge_label'   => '',
						'badge_tone'    => '',
						'photo_variant' => 'sp-photo--cream',
						'tagline'       => 'Chicken tortellini soup',
						'desc'          => 'Chicken, cheese tortellini, vegetables, savory broth',
						'guid'          => '643ce289-6207-4e35-ae48-f9b697ddaa9c',
						'icon'          => 'fa-coffee',
						'image'         => '', // fill with an image URL to replace the icon.
					),
					array(
						'category'      => 'Salad',
						'name'          => 'Berry Burrata',
						'price'         => '$14.50',
						'old_price'     => '',
						'badge_label'   => '',
						'badge_tone'    => '',
						'photo_variant' => 'sp-photo--brown',
						'tagline'       => 'Berry burrata salad',
						'desc'          => 'Seasonal berries, baby spinach, burrata, fresh basil, honey vinaigrette, toasted almonds',
						'guid'          => 'eebb8c22-98c4-42f4-bace-e8531b315ef8',
						'icon'          => 'fa-leaf',
						'image'         => '',
					),
					array(
						'category'      => 'Main',
						'name'          => 'Chicken Pesto Wrap',
						'price'         => '$14.50',
						'old_price'     => '',
						'badge_label'   => '',
						'badge_tone'    => '',
						'photo_variant' => '',
						'tagline'       => 'Chicken pesto wrap',
						'desc'          => 'Grilled chicken, basil pesto, fresh mozzarella, roasted tomato, arugula, whole wheat tortilla',
						'guid'          => '9d68a02d-2591-43ce-b524-cd048d4dac4f',
						'icon'          => 'fa-cutlery',
						'image'         => '',
					),
					array(
						'category'      => 'Dessert',
						'name'          => 'Mama Kay\'s Cheesecake',
						'price'         => '$11',
						'old_price'     => '',
						'badge_label'   => '',
						'badge_tone'    => '',
						'photo_variant' => 'sp-photo--cream',
						'tagline'       => 'Mama Kay\'s cheesecake',
						'desc'          => '',
						'guid'          => '90684644-a3b9-49f3-9ebe-d1021a0a9db6',
						'icon'          => 'fa-birthday-cake',
						'image'         => '',
					),
				);
				foreach ( $sp_products as $sp_pi => $p ) : ?>
					<div class="col-12 col-sm-6 col-lg-3 wow sp-anim-up" data-wow-delay="<?php echo esc_attr( ( $sp_pi * 0.1 ) . 's' ); ?>">
						<article class="sp-card" data-toast-guid="<?php echo esc_attr( $p['guid'] ?? '' ); ?>">
							<div class="sp-card__img position-relative">
								<?php if ( $p['badge_label'] ) : ?>
									<span class="sp-badge<?php echo $p['badge_tone'] ? ' sp-badge--' . esc_attr( $p['badge_tone'] ) : ''; ?>"><?php echo esc_html( $p['badge_label'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $p['image'] ) ) : ?>
									<img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" class="sp-card__photo position-absolute top-0 start-0 w-100 h-100" />
								<?php else : ?>
									<div class="sp-card__icon-wrap <?php echo esc_attr( $p['photo_variant'] ); ?> position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
										<i class="fa <?php echo esc_attr( $p['icon'] ); ?> sp-card__icon" aria-hidden="true"></i>
									</div>
								<?php endif; ?>
							</div>
							<div>
								<div class="sp-card__cat"><?php echo esc_html( $p['category'] ); ?></div>
								<h3 class="sp-card__title mt-1"><?php echo esc_html( $p['name'] ); ?></h3>
								<?php if ( ! empty( $p['desc'] ) ) : ?>
									<p class="sp-card__desc mt-1"><?php echo esc_html( $p['desc'] ); ?></p>
								<?php endif; ?>
							</div>
							<div class="sp-card__row">
								<div class="sp-card__price">
									<?php if ( $p['old_price'] ) : ?><s><?php echo esc_html( $p['old_price'] ); ?></s><?php endif; ?>
									<?php echo esc_html( $p['price'] ); ?>
								</div>
								<a href="#" class="sp-card__add" role="button">Add</a>
							</div>
						</article>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $products_btn_text ) : ?>
				<div class="d-flex justify-content-center mt-5">
					<?php if ( $products_btn_link ) : ?>
						<a href="<?php echo esc_url( $products_btn_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_products_footer_btn_classes', 'sp-btn sp-btn--dark' ) ); ?>"><?php echo esc_html( $products_btn_text ); ?></a>
					<?php else : ?>
						<a href="<?php echo esc_url( $products_btn_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_products_footer_btn_classes', 'sp-btn sp-btn--dark' ) ); ?>"><?php echo esc_html( $products_btn_text ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php /* ── BISTRO INTRO ─────────────────────────────────────────── */ ?>
	<?php
		$bistro_image        = sp_home_meta( '_sp_home_bistro_image' );
		$bistro_image_id     = get_post_meta( get_the_ID(), '_sp_home_bistro_image_id', true );
		$bistro_chalk_script = sp_home_meta( '_sp_home_bistro_chalk_script', '' );
		$bistro_chalk_title  = sp_home_meta( '_sp_home_bistro_chalk_title', 'Today&rsquo;s Suggested Menu' );
		$bistro_eyebrow      = sp_home_meta( '_sp_home_bistro_eyebrow', 'The Bistro' );
		$bistro_title        = sp_home_meta( '_sp_home_bistro_title', 'Lunch &amp; dinner,<br/><em>French at heart.</em>' );
		$bistro_body         = sp_home_meta( '_sp_home_bistro_body', 'A short, seasonal menu of sandwiches, cassoulets, ni&ccedil;oises, and whatever the chef picked up at the farmers&rsquo; market this week. Wines by the glass start at $8.' );
		$bistro_btn1_text    = sp_home_meta( '_sp_home_bistro_btn1_text', 'See the menu' );
		$bistro_btn1_link    = sp_home_meta( '_sp_home_bistro_btn1_link', '' );
		$bistro_btn2_text    = sp_home_meta( '_sp_home_bistro_btn2_text', 'Reserve' );
		$bistro_btn2_link    = sp_home_meta( '_sp_home_bistro_btn2_link', '' );
	?>
	<section class="sp-bistro position-relative wow sp-anim-up">
		<div class="row g-0 align-items-stretch sp-bistro__row">
			<div class="col-12 col-lg-4">
				<?php if ( $bistro_image ) : ?>
					<?php $bistro_alt = $bistro_image_id ? get_post_meta( $bistro_image_id, '_wp_attachment_image_alt', true ) : ''; ?>
					<img src="<?php echo esc_url( $bistro_image ); ?>" alt="<?php echo esc_attr( $bistro_alt ); ?>" class="sp-bistro__photo h-100 w-100" style="object-fit:cover;" />
				<?php else : ?>
					<div class="sp-photo sp-photo--dark sp-bistro__photo h-100">
						<span class="sp-photo__label">Bistro dining room &mdash; evening</span>
					</div>
				<?php endif; ?>
			</div>
			<div class="col-12 col-lg-4 d-flex align-items-center justify-content-center py-5">
				<div class="sp-chalk sp-bistro__chalk">
					<div class="text-center mb-4">
						<?php if ( $bistro_chalk_script ) : ?>
							<span class="sp-bistro__chalk-script"><?php echo wp_kses_post( $bistro_chalk_script ); ?></span>
						<?php endif; ?>
						<div class="sp-bistro__chalk-title fst-italic"><?php echo wp_kses_post( $bistro_chalk_title ); ?></div>
						<div class="sp-bistro__chalk-rule mx-auto"></div>
					</div>
					<ul class="sp-bistro__menu list-unstyled d-flex flex-column m-0 p-0">
						<?php
						// Today's suggested menu — same Toast items as the featured cards above.
						$sp_specials = array(
							array( 'name' => 'Chicken Tortellini', 'price' => '6',     'guid' => '643ce289-6207-4e35-ae48-f9b697ddaa9c' ),
							array( 'name' => 'Berry Burrata',      'price' => '14.50', 'guid' => 'eebb8c22-98c4-42f4-bace-e8531b315ef8' ),
							array( 'name' => 'Chicken Pesto Wrap', 'price' => '14.50', 'guid' => '9d68a02d-2591-43ce-b524-cd048d4dac4f' ),
							array( 'name' => 'Mama Kay\'s Cheesecake', 'price' => '11', 'guid' => '90684644-a3b9-49f3-9ebe-d1021a0a9db6' ),
						);
						foreach ( $sp_specials as $sp_special ) : ?>
							<li class="sp-bistro__menu-item d-flex align-items-baseline" data-toast-guid="<?php echo esc_attr( $sp_special['guid'] ); ?>">
								<span class="fst-italic"><?php echo esc_html( $sp_special['name'] ); ?></span>
								<span class="sp-bistro__dots flex-grow-1"></span>
								<span class="sp-bistro__price"><?php echo esc_html( $sp_special['price'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<div class="col-12 col-lg-4 d-flex align-items-center sp-bistro__copy">
				<div>
					<span class="sp-eyebrow sp-bistro__eyebrow"><?php echo wp_kses_post( $bistro_eyebrow ); ?></span>
					<h2 class="sp-bistro__title mt-3"><?php echo wp_kses_post( $bistro_title ); ?></h2>
					<p class="sp-bistro__body mt-4"><?php echo wp_kses_post( $bistro_body ); ?></p>
					<div class="d-flex flex-wrap gap-3 mt-4">
						<?php if ( $bistro_btn1_text ) : ?>
							<?php if ( $bistro_btn1_link ) : ?>
								<a href="<?php echo esc_url( $bistro_btn1_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_bistro_btn1_classes', 'sp-btn sp-btn--primary' ) ); ?>"><?php echo esc_html( $bistro_btn1_text ); ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( $bistro_btn1_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_bistro_btn1_classes', 'sp-btn sp-btn--primary' ) ); ?>"><?php echo esc_html( $bistro_btn1_text ); ?></a>
							<?php endif; ?>
						<?php endif; ?>
						<?php if ( $bistro_btn2_text ) : ?>
							<?php if ( $bistro_btn2_link ) : ?>
								<a href="<?php echo esc_url( $bistro_btn2_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_bistro_btn2_classes', 'sp-btn sp-btn--ghost-light' ) ); ?>"><?php echo esc_html( $bistro_btn2_text ); ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( $bistro_btn2_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_bistro_btn2_classes', 'sp-btn sp-btn--ghost-light' ) ); ?>"><?php echo esc_html( $bistro_btn2_text ); ?></a>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php /* ── EDITORIAL ────────────────────────────────────────────── */ ?>
	<?php
		$editorial_banner_text = sp_home_meta( '_sp_home_editorial_banner_text', 'Spring menu &middot; in season now' );
		$editorial_banner_list = sp_home_meta( '_sp_home_editorial_banner_list', 'Strawberry &middot; Asparagus &middot; Basil &middot; Rhubarb' );
		$sp_editorial = sp_home_group( '_sp_home_editorial_columns', array(
			array(
				'eyebrow' => 'Process',
				'title'   => 'Long ferments, slow days',
				'body'    => 'Our sourdough proofs for 36 hours. Croissants get three days. Patience is the secret ingredient &mdash; and the only one we won&rsquo;t put on the label.',
			),
			array(
				'eyebrow' => 'Sourcing',
				'title'   => 'A short ingredient list',
				'body'    => 'Butter from Vermont, flour from Carolina Ground, honey from a beekeeper in Cataula. We name them on the menu because they deserve it.',
			),
			array(
				'eyebrow' => 'Community',
				'title'   => 'Born on Broadway',
				'body'    => 'We share a kitchen line with three other restaurants in the Uptown Life family. When you eat here, you support a whole block of cooks.',
			),
		) );
	?>
	<section class="sp-editorial">
		<div class="container">
			<div class="sp-editorial__banner d-inline-flex align-items-center rounded-pill text-uppercase mb-5 wow sp-anim-up">
				<span class="sp-editorial__banner-icon rounded-circle d-inline-flex align-items-center justify-content-center">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
						<path d="M12 22c5-3 8-7 8-12V5l-8 3-8-3v5c0 5 3 9 8 12z"/>
						<path d="M12 11v11"/>
					</svg>
				</span>
				<span><?php echo wp_kses_post( $editorial_banner_text ); ?></span>
				<span class="sp-editorial__banner-dash fw-normal">&mdash;</span>
				<span class="sp-editorial__banner-list fw-normal"><?php echo wp_kses_post( $editorial_banner_list ); ?></span>
			</div>

			<div class="row g-4">
				<?php
				foreach ( $sp_editorial as $sp_idx => $sp_col ) :
					$sp_col = wp_parse_args( $sp_col, array( 'eyebrow' => '', 'title' => '', 'body' => '' ) ); ?>
					<div class="col-12 col-md-4 wow sp-anim-up" data-wow-delay="<?php echo esc_attr( ( $sp_idx * 0.12 ) . 's' ); ?>">
						<article class="d-flex flex-column gap-3">
							<div class="sp-editorial__head d-flex align-items-center">
								<span class="sp-script sp-editorial__num">0<?php echo (int) $sp_idx + 1; ?></span>
								<span class="sp-eyebrow"><?php echo esc_html( $sp_col['eyebrow'] ); ?></span>
							</div>
							<h3 class="sp-editorial__title fst-italic fw-normal"><?php echo esc_html( $sp_col['title'] ); ?></h3>
							<p class="sp-editorial__body"><?php echo $sp_col['body']; // entities intentional ?></p>
						</article>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php /* ── HOMEPAGE SECTIONS ( repeatable, alternating ) ────────── */ ?>
	<?php
		$sp_sections = get_post_meta( get_the_ID(), 'homepage_sections_repeatable_group', true );
		$sp_index    = 0;

		// Drop empty rows up front so the last rendered row is known ( for the --last modifier ).
		$sp_rows = array();
		if ( ! empty( $sp_sections ) && is_array( $sp_sections ) ) {
			foreach ( $sp_sections as $sp_section ) {
				if ( ! is_array( $sp_section ) ) {
					continue;
				}
				$sp_row_img  = isset( $sp_section['background_image'] ) ? sp_get_cmb2_image_url( $sp_section['background_image'] ) : '';
				$sp_row_text = ( isset( $sp_section['title'] ) ? $sp_section['title'] : '' ) . ( isset( $sp_section['subtitle'] ) ? $sp_section['subtitle'] : '' );
				$sp_row_para = isset( $sp_section['paragraph'] ) ? (string) $sp_section['paragraph'] : '';
				if ( ! $sp_row_img && '' === trim( $sp_row_text ) && '' === trim( wp_strip_all_tags( $sp_row_para ) ) ) {
					continue;
				}
				$sp_rows[] = $sp_section;
			}
		}
		$sp_rows_count = count( $sp_rows );

		// IDs already used on the page ( header, footer, widgets, scripts ) plus common layout IDs,
		// so section anchors never produce duplicate IDs.
		$sp_used_ids = array( 'header', 'footer', 'colophon', 'logo', 'main', 'primary', 'masthead', 'content', 'wrapper', 'page-wrap', 'top-bar', 'visit-us', 'our-story', 'guest-attire-section' );
		foreach ( array_merge( (array) glob( get_template_directory() . '/*.php' ), (array) glob( get_template_directory() . '/templates/*.php' ), array( get_stylesheet_directory() . '/footer.php', __FILE__ ) ) as $sp_tpl_path ) {
			if ( is_readable( $sp_tpl_path ) && preg_match_all( '/\sid=["\']([A-Za-z][\w-]*)["\']/', (string) file_get_contents( $sp_tpl_path ), $sp_id_matches ) ) {
				$sp_used_ids = array_merge( $sp_used_ids, $sp_id_matches[1] );
			}
		}
	?>
	<?php if ( $sp_rows_count ) : ?>
		<?php
		foreach ( $sp_rows as $sp_section ) :
			$sp_bg        = isset( $sp_section['background_image'] ) ? $sp_section['background_image'] : '';
			$sp_image_url = sp_get_cmb2_image_url( $sp_bg );
			$sp_image_id  = isset( $sp_section['background_image_id'] ) ? (int) $sp_section['background_image_id'] : 0;
			$sp_title     = isset( $sp_section['title'] ) ? $sp_section['title'] : '';
			$sp_subtitle  = isset( $sp_section['subtitle'] ) ? $sp_section['subtitle'] : '';
			$sp_paragraph = isset( $sp_section['paragraph'] ) ? $sp_section['paragraph'] : '';
			$sp_btn_text  = isset( $sp_section['button1_text'] ) ? $sp_section['button1_text'] : '';
			$sp_btn_link  = isset( $sp_section['button1_link'] ) ? $sp_section['button1_link'] : '';

			// First row: text left, image right ( alternates with Our Story's image-left layout ); each next row flips.
			$sp_text_left = ( 0 === $sp_index % 2 );
			$sp_slug      = sanitize_title( $sp_title );
			if ( $sp_slug ) {
				$sp_base_slug = $sp_slug;
				$sp_suffix    = 2;
				while ( in_array( $sp_slug, $sp_used_ids, true ) ) {
					$sp_slug = $sp_base_slug . '-' . $sp_suffix;
					$sp_suffix++;
				}
				$sp_used_ids[] = $sp_slug;
			}
			$sp_is_last = ( $sp_index === $sp_rows_count - 1 );
			?>
		<section<?php echo $sp_slug ? ' id="' . esc_attr( $sp_slug ) . '"' : ''; ?> class="sp-home-section<?php echo $sp_is_last ? ' sp-home-section--last' : ''; ?> position-relative wow sp-anim-up">
			<div class="container">
				<div class="row align-items-center g-5">
					<div class="col-12 col-md-6 <?php echo $sp_text_left ? 'order-md-2' : 'order-md-1'; ?>">
						<?php if ( $sp_image_url ) : ?>
							<?php $sp_alt = $sp_image_id ? get_post_meta( $sp_image_id, '_wp_attachment_image_alt', true ) : ''; ?>
							<img src="<?php echo esc_url( $sp_image_url ); ?>" alt="<?php echo esc_attr( $sp_alt ? $sp_alt : $sp_title ); ?>" class="d-block w-100 rounded sp-home-section__img" loading="lazy" />
						<?php else : ?>
							<div class="sp-photo sp-photo--cream sp-home-section__img rounded">
								<span class="sp-photo__label"><?php echo esc_html( $sp_title ? $sp_title : 'Section image' ); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<div class="col-12 col-md-6 <?php echo $sp_text_left ? 'order-md-1' : 'order-md-2'; ?>">
						<?php if ( $sp_subtitle ) : ?>
							<span class="sp-eyebrow"><?php echo esc_html( $sp_subtitle ); ?></span>
						<?php endif; ?>
						<?php if ( $sp_title ) : ?>
							<h2 class="sp-home-section__title mt-3"><?php echo esc_html( $sp_title ); ?></h2>
						<?php endif; ?>
						<?php if ( $sp_paragraph ) : ?>
							<div class="sp-home-section__body mt-4"><?php echo wp_kses_post( wpautop( $sp_paragraph ) ); ?></div>
						<?php endif; ?>
						<?php if ( $sp_btn_text && $sp_btn_link ) : ?>
							<a href="<?php echo esc_url( $sp_btn_link ); ?>" class="sp-btn sp-btn--primary d-inline-flex mt-4"><?php echo esc_html( $sp_btn_text ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
			<?php
			$sp_index++;
		endforeach;
		?>
	<?php endif; ?>

	<?php /* ── SEO CONTENT ( page editor ) ───────────────────────────── */ ?>
	<?php
	$sp_seo_content = (string) get_post_field( 'post_content', get_the_ID() );
	$sp_seo_html    = '' !== trim( $sp_seo_content ) ? apply_filters( 'the_content', $sp_seo_content ) : '';
	// Show when there is visible text, or media-only content ( image, video, embed ) with no text.
	$sp_seo_show = '' !== trim( wp_strip_all_tags( $sp_seo_html ) ) || preg_match( '/<(img|picture|video|audio|iframe|svg|figure|embed|object)\b/i', $sp_seo_html );
	?>
	<?php if ( $sp_seo_show ) : ?>
	<section class="sp-seo-content">
		<div class="container">
			<div class="sp-seo-content__inner entry-content mx-auto">
				<?php echo $sp_seo_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php /* ── VISIT US ─────────────────────────────────────────────── */ ?>
	<?php
		$visit_eyebrow   = sp_home_meta( '_sp_home_visit_eyebrow', 'Find us' );
		$visit_title     = sp_home_meta( '_sp_home_visit_title', 'On the corner of <em>Broadway &amp; 11th.</em>' );
		$visit_body      = sp_home_meta( '_sp_home_visit_body', 'Three blocks south of the RiverCenter, with parking on 11th and a covered patio when the weather behaves.' );
		$visit_btn1_text = sp_home_meta( '_sp_home_visit_btn1_text', 'Get directions' );
		$visit_btn1_link = sp_home_meta( '_sp_home_visit_btn1_link', '' );
		$visit_btn2_text = sp_home_meta( '_sp_home_visit_btn2_text', 'Call 706-330-3972' );
		$visit_btn2_link = sp_home_meta( '_sp_home_visit_btn2_link', '' );
		$visit_address   = sp_home_meta( '_sp_home_visit_address', '3718 2nd Ave<br/>Columbus, GA 31901' );
		$visit_hours     = sp_home_meta( '_sp_home_visit_hours', 'Mon &ndash; Fri<br/>7:30 &ndash; 5:00<br/><span class="sp-visit__info-muted">Sat &amp; Sun closed</span>' );
	?>
	<section class="sp-visit wow sp-anim-up">
		<div class="container">
			<div class="sp-visit__card position-relative overflow-hidden rounded">
				<div class="row align-items-center g-5">
					<div class="col-12 col-md-7 position-relative">
						<span class="sp-eyebrow"><?php echo wp_kses_post( $visit_eyebrow ); ?></span>
						<h2 class="sp-visit__title mt-3"><?php echo wp_kses_post( $visit_title ); ?></h2>
						<p class="sp-visit__body mt-4"><?php echo wp_kses_post( $visit_body ); ?></p>
						<div class="d-flex flex-wrap gap-3 mt-4">
							<?php if ( $visit_btn1_text ) : ?>
								<?php if ( $visit_btn1_link ) : ?>
									<a href="<?php echo esc_url( $visit_btn1_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_visit_btn1_classes', 'sp-btn sp-btn--dark' ) ); ?>"><?php echo esc_html( $visit_btn1_text ); ?></a>
								<?php else : ?>
									<a href="<?php echo esc_url( $visit_btn1_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_visit_btn1_classes', 'sp-btn sp-btn--dark' ) ); ?>"><?php echo esc_html( $visit_btn1_text ); ?></a>
								<?php endif; ?>
							<?php endif; ?>
							<?php if ( $visit_btn2_text ) : ?>
								<?php if ( $visit_btn2_link ) : ?>
									<a href="<?php echo esc_url( $visit_btn2_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_visit_btn2_classes', 'sp-btn sp-btn--ghost' ) ); ?>"><?php echo esc_html( $visit_btn2_text ); ?></a>
								<?php else : ?>
									<a href="<?php echo esc_url( $visit_btn2_link ?: '#' ); ?>" class="<?php echo esc_attr( sp_home_meta( '_sp_home_visit_btn2_classes', 'sp-btn sp-btn--ghost' ) ); ?>"><?php echo esc_html( $visit_btn2_text ); ?></a>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</div>
					<div class="col-12 col-md-5 position-relative">
						<div class="row g-4">
							<div class="col-6">
								<div class="sp-eyebrow mb-3">Address</div>
								<div class="sp-visit__info">
									<?php echo wp_kses_post( $visit_address ); ?>
								</div>
							</div>
							<div class="col-6">
								<div class="sp-eyebrow mb-3">Hours</div>
								<div class="sp-visit__info">
									<?php echo wp_kses_post( $visit_hours ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

</div><?php /* .sp.sp-page */ ?>

<?php get_footer(); ?>
