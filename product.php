<?php
/**
 * HIB Before & After settings and behavior.
 *
 * @package HIB_Essentials
 */

namespace HIB\Essentials\HibBeforeAfter;

defined( 'ABSPATH' ) || exit;

/**
 * Describe settings, validation rules, and translated defaults.
 *
 * @return array Field definitions keyed by setting name.
 */
function fields(): array {
	$images = __( 'Images', 'hib-before-after' );
	$style  = __( 'Frame and handle', 'hib-before-after' );
	$labels = __( 'Labels', 'hib-before-after' );
	$motion = __( 'Interaction', 'hib-before-after' );
	return array(
		'before'       => array(
			'type'    => 'media',
			'label'   => __( 'Before image', 'hib-before-after' ),
			'default' => 0,
			'group'   => $images,
		),
		'after'        => array(
			'type'    => 'media',
			'label'   => __( 'After image', 'hib-before-after' ),
			'default' => 0,
			'group'   => $images,
			'help'    => __( 'Choose two images of the same view. Add image descriptions in the Media Library.', 'hib-before-after' ),
		),
		'example'      => array(
			'type'    => 'select',
			'label'   => __( 'Illustrated example when both images are empty', 'hib-before-after' ),
			'default' => 'interior',
			'group'   => $images,
			'options' => array(
				'none'     => __( 'Hide comparison', 'hib-before-after' ),
				'photo'    => __( 'Photography · light and shade', 'hib-before-after' ),
				'craft'    => __( 'Carpentry · new facade', 'hib-before-after' ),
				'car'      => __( 'Detailing · a polished finish', 'hib-before-after' ),
				'interior' => __( 'Interior · a new living room', 'hib-before-after' ),
				'garden'   => __( 'Garden · planting a border', 'hib-before-after' ),
				'edit'     => __( 'Editing · color grading', 'hib-before-after' ),
				'web'      => __( 'Web design · a new layout', 'hib-before-after' ),
			),
		),
		'ratio'        => array(
			'type'    => 'select',
			'label'   => __( 'Aspect ratio', 'hib-before-after' ),
			'default' => 'auto',
			'group'   => $images,
			'options' => array(
				'auto' => __( 'Match before image', 'hib-before-after' ),
				'16-9' => '16:9',
				'3-2'  => '3:2',
				'4-3'  => '4:3',
				'1-1'  => '1:1',
				'4-5'  => '4:5',
				'9-16' => '9:16',
			),
		),
		'fit'          => array(
			'type'    => 'select',
			'label'   => __( 'Image fitting', 'hib-before-after' ),
			'default' => 'cover',
			'group'   => $images,
			'options' => array(
				'cover'   => __( 'Fill and crop', 'hib-before-after' ),
				'contain' => __( 'Fit entire image', 'hib-before-after' ),
			),
		),
		'design'       => array(
			'type'    => 'select',
			'label'   => __( 'Design', 'hib-before-after' ),
			'default' => 'classic',
			'group'   => $style,
			'options' => array(
				'minimal'      => __( 'Minimal', 'hib-before-after' ),
				'photographer' => __( 'Photographer', 'hib-before-after' ),
				'classic'      => __( 'Classic', 'hib-before-after' ),
				'retro'        => __( 'Retro', 'hib-before-after' ),
				'arrows'       => __( 'Arrow Handle', 'hib-before-after' ),
				'vertical'     => __( 'Vertical Reveal', 'hib-before-after' ),
			),
		),
		'line'         => array(
			'type'    => 'color',
			'label'   => __( 'Divider color', 'hib-before-after' ),
			'default' => '#ffffff',
			'group'   => $style,
		),
		'thickness'    => array(
			'type'    => 'number',
			'label'   => __( 'Divider width (px)', 'hib-before-after' ),
			'default' => 3,
			'min'     => 1,
			'max'     => 12,
			'group'   => $style,
		),
		'handle'       => array(
			'type'    => 'select',
			'label'   => __( 'Handle', 'hib-before-after' ),
			'default' => 'round',
			'group'   => $style,
			'options' => array(
				'round'  => __( 'Round', 'hib-before-after' ),
				'square' => __( 'Square', 'hib-before-after' ),
				'grip'   => __( 'Grip', 'hib-before-after' ),
				'arrows' => __( 'Arrows', 'hib-before-after' ),
			),
		),
		'handle_color' => array(
			'type'    => 'color',
			'label'   => __( 'Handle color', 'hib-before-after' ),
			'default' => '#264653',
			'group'   => $style,
		),
		'size'         => array(
			'type'    => 'number',
			'label'   => __( 'Handle size (px)', 'hib-before-after' ),
			'default' => 44,
			'min'     => 24,
			'max'     => 90,
			'group'   => $style,
		),
		'radius'       => array(
			'type'    => 'number',
			'label'   => __( 'Corner radius (px)', 'hib-before-after' ),
			'default' => 16,
			'min'     => 0,
			'max'     => 100,
			'group'   => $style,
		),
		'border'       => array(
			'type'    => 'number',
			'label'   => __( 'Frame width (px)', 'hib-before-after' ),
			'default' => 0,
			'min'     => 0,
			'max'     => 24,
			'group'   => $style,
		),
		'border_color' => array(
			'type'    => 'color',
			'label'   => __( 'Frame color', 'hib-before-after' ),
			'default' => '#264653',
			'group'   => $style,
		),
		'shadow'       => array(
			'type'    => 'checkbox',
			'label'   => __( 'Frame shadow', 'hib-before-after' ),
			'default' => true,
			'group'   => $style,
		),
		'labels'       => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show labels', 'hib-before-after' ),
			'default' => true,
			'group'   => $labels,
		),
		'before_text'  => array(
			'type'    => 'text',
			'label'   => __( 'Before label', 'hib-before-after' ),
			'default' => __( 'Before', 'hib-before-after' ),
			'group'   => $labels,
		),
		'after_text'   => array(
			'type'    => 'text',
			'label'   => __( 'After label', 'hib-before-after' ),
			'default' => __( 'After', 'hib-before-after' ),
			'group'   => $labels,
		),
		'axis'         => array(
			'type'    => 'select',
			'label'   => __( 'Direction', 'hib-before-after' ),
			'default' => 'horizontal',
			'group'   => $motion,
			'options' => array(
				'horizontal' => __( 'Horizontal', 'hib-before-after' ),
				'vertical'   => __( 'Vertical', 'hib-before-after' ),
			),
		),
		'start'        => array(
			'type'    => 'number',
			'label'   => __( 'Start position (%)', 'hib-before-after' ),
			'default' => 50,
			'min'     => 0,
			'max'     => 100,
			'group'   => $motion,
		),
		'hover'        => array(
			'type'    => 'checkbox',
			'label'   => __( 'Follow mouse on hover', 'hib-before-after' ),
			'default' => false,
			'group'   => $motion,
		),
		'intro'        => array(
			'type'    => 'checkbox',
			'label'   => __( 'Show a brief introduction', 'hib-before-after' ),
			'default' => false,
			'group'   => $motion,
		),
		'demo'         => array(
			'type'    => 'checkbox',
			'label'   => __( 'Repeat demonstration with pause control', 'hib-before-after' ),
			'default' => false,
			'group'   => $motion,
		),
	);
}

/**
 * Group design values by preset without replacing user content.
 *
 * @return array Setting overrides keyed by design.
 */
function presets(): array {
	$base = array(
		'line'         => '#ffffff',
		'thickness'    => 3,
		'handle'       => 'round',
		'handle_color' => '#264653',
		'size'         => 44,
		'radius'       => 16,
		'border'       => 0,
		'border_color' => '#264653',
		'shadow'       => true,
		'axis'         => 'horizontal',
	);
	return array(
		'classic'      => $base,
		'minimal'      => array(
			'thickness' => 1,
			'handle'    => 'grip',
			'size'      => 30,
			'radius'    => 0,
			'shadow'    => false,
		) + $base,
		'photographer' => array(
			'thickness'    => 2,
			'handle'       => 'square',
			'size'         => 34,
			'radius'       => 3,
			'border'       => 8,
			'border_color' => '#202427',
			'handle_color' => '#202427',
		) + $base,
		'retro'        => array(
			'border'       => 5,
			'radius'       => 32,
			'size'         => 52,
			'line'         => '#e9c46a',
			'handle_color' => '#7f341f',
		) + $base,
		'arrows'       => array(
			'handle'    => 'arrows',
			'size'      => 56,
			'thickness' => 4,
		) + $base,
		'vertical'     => array(
			'axis'         => 'vertical',
			'handle'       => 'grip',
			'handle_color' => '#165d55',
		) + $base,
	);
}

/**
 * Draw one layer of a matched pair on the same coordinate system.
 *
 * @param string $scene Built-in illustration key.
 * @param bool   $after Whether to show the completed scene.
 * @param string $label Accessible name for this layer.
 *
 * @return string Inline SVG with an accessible image label.
 */
function illustration( string $scene, bool $after, string $label ): string {
	$sky  = $after ? '#bce6df' : '#dedbd2';
	$ink  = $after ? '#264653' : '#626667';
	$warm = $after ? '#e76f51' : '#aa9e89';
	$art  = '<rect width="600" height="360" fill="' . $sky . '"/>';
	switch ( $scene ) {
		case 'craft':
			$art .= '<path d="M0 282h600v78H0Z" fill="#728976"/><path d="M122 146h356v154H122Z" fill="' . $warm . '"/>';
			for ( $x = 126; $x < 480; $x += 16 ) {
				$art .= '<path d="M' . $x . ' 146v154" stroke="' . $ink . '" opacity=".28"/>';
			}
			$art .= '<path d="M89 151 166 57H434L511 151Z" fill="' . $ink . '"/><path d="M161 185h68v65h-68ZM371 185h68v65h-68ZM269 184h62v116h-62Z" fill="' . $ink . '" stroke="#fff9e9" stroke-width="8"/>';
			if ( $after ) {
				$art .= '<path d="M262 305h76m-86 10h96M195 185v65m210-65v65m-244-32h68m142 0h68" stroke="#fff9e9" stroke-width="5"/>';
			}
			break;
		case 'car':
			$art .= '<path d="M0 249h600v111H0Z" fill="' . $ink . '"/><path d="M65 252v-56q8-30 91-36l61-55h146l75 57q91 5 102 37v53Z" fill="' . $warm . '" stroke="' . $ink . '" stroke-width="7"/><path d="M190 159l40-40h53v40Zm109 0v-40h55l55 40Z" fill="' . $ink . '"/>';
			foreach ( array( 160, 441 ) as $x ) {
				$art .= '<circle cx="' . $x . '" cy="247" r="44" fill="#202c34"/><circle cx="' . $x . '" cy="247" r="25" fill="' . $sky . '"/>';
			}
			$art .= $after ? '<path d="M88 188h407M134 86v43m-22-21h44m277-37v48m-24-24h48" stroke="#fff" stroke-width="7" stroke-linecap="round"/>' : '<path d="M79 205Q153 167 250 210T517 211V242H84Z" fill="#816956" opacity=".7"/>';
			break;
		case 'garden':
			$art .= '<path d="M0 178H600V360H0Z" fill="#98a986"/><path d="M-20 312Q140 160 318 234T620 202" fill="none" stroke="#7f6148" stroke-width="85"/>';
			if ( $after ) {
				for ( $i = 1; $i < 16; ++$i ) {
					$x    = $i * 38;
					$y    = 140 + (int) ( 40 * cos( $i * 0.4 ) );
					$art .= '<path d="M' . $x . ' ' . $y . 'V246" stroke="#2b6757" stroke-width="8"/><circle cx="' . $x . '" cy="' . $y . '" r="32" fill="' . ( $i % 2 ? '#f5ae56' : '#e76f51' ) . '"/><circle cx="' . $x . '" cy="' . $y . '" r="11" fill="#fff3c8"/>';
				}
			}
			break;
		case 'web':
			$art .= '<rect x="76" y="46" width="448" height="268" rx="14" fill="#fffaf4"/><path d="M76 85h448" stroke="' . $ink . '" stroke-width="4"/><path d="M101 67h1m15 0h1m15 0h1" stroke="' . $warm . '" stroke-width="9" stroke-linecap="round"/>';
			$art .= $after ? '<rect x="101" y="104" width="398" height="111" rx="9" fill="#264653"/><circle cx="414" cy="158" r="46" fill="#e9c46a"/><path d="M120 144h168m-168 27h114" stroke="#fff" stroke-width="15"/><path d="M101 257h121m17 0h121m17 0h121" stroke="#e76f51" stroke-width="52"/>' : '<path d="M102 129h287m-287 42h376m-376 26h364m-364 26h388m-388 26h317m-317 26h272" stroke="#a9afa9" stroke-width="14"/>';
			break;
		case 'photo':
		case 'edit':
			if ( 'edit' === $scene ) {
				$ink  = $after ? '#253958' : '#727272';
				$warm = $after ? '#f4a261' : '#c7c7c7';
			}
			$art .= '<circle cx="398" cy="116" r="68" fill="' . $warm . '"/><path d="M0 254 166 104 290 237 346 170 600 285V360H0Z" fill="' . $ink . '"/><path d="M0 311Q152 230 291 274T600 236V360H0Z" fill="' . ( $after ? '#2a9d8f' : '#898a89' ) . '"/>';
			if ( 'photo' === $scene ) {
				$art .= $after ? '<path d="M113 152 166 104 222 164 160 145Z" fill="#fff"/>' : '<rect width="600" height="360" fill="#142436" opacity=".53"/>';
			}
			break;
		default:
			$art .= '<path d="M0 268h600v92H0Z" fill="#e2bb8f"/><path d="M248 52h104v83H248Z" fill="' . $ink . '" stroke="#fffaf0" stroke-width="10"/><circle cx="310" cy="91" r="25" fill="' . $warm . '"/><path d="M160 261v41m280-41v41" stroke="' . $ink . '" stroke-width="10"/><rect x="138" y="169" width="324" height="110" rx="26" fill="' . $ink . '"/><path d="M133 243h334" stroke="' . $ink . '" stroke-width="41" stroke-linecap="round"/>';
			if ( $after ) {
				$art .= '<rect x="177" y="195" width="73" height="52" rx="13" fill="#e9c46a"/><rect x="350" y="195" width="73" height="52" rx="13" fill="#e76f51"/><path d="M86 287V117m-44 0 16-52h56l16 52Z" stroke="#264653" fill="#fff0d6" stroke-width="6"/><path d="M512 273l-8-98m6 31 36-55m-39 49-36-57" stroke="#22645b" stroke-width="16" stroke-linecap="round"/><path d="M484 225h56l-8 64h-40Z" fill="#e76f51"/>';
			}
	}
	return '<svg viewBox="0 0 600 360" role="img" aria-label="' . esc_attr( $label ) . '" preserveAspectRatio="xMidYMid slice">' . $art . '</svg>';
}

/**
 * Compare two Media Library images or a built-in pair of drawings.
 *
 * @param array $s       Normalized settings.
 * @param bool  $preview Whether this is an editor or settings preview.
 *
 * @return string HTML for the current context.
 */
function render( array $s, bool $preview = false ): string {
	$before = (int) $s['before'];
	$after  = (int) $s['after'];
	$ratio  = '600 / 360';
	$a      = '' !== $s['before_text'] ? $s['before_text'] : __( 'Before', 'hib-before-after' );
	$b      = '' !== $s['after_text'] ? $s['after_text'] : __( 'After', 'hib-before-after' );
	if ( ! $before && ! $after && 'none' !== $s['example'] ) {
		$scene  = fields()['example']['options'][ $s['example'] ];
		$images = array( illustration( $s['example'], false, "$a · $scene" ), illustration( $s['example'], true, "$b · $scene" ) );
	} else {
		$images = array();
		foreach ( array( $before, $after ) as $id ) {
			$image = $id && wp_attachment_is_image( $id ) ? wp_get_attachment_image( $id, 'large', false, array( 'class' => 'hibe-ba-image' ) ) : '';
			if ( ! $image ) {
				return $preview ? '<p>' . esc_html( __( 'Select both images to compare them.', 'hib-before-after' ) ) . '</p>' : '';
			}
			$images[] = $image;
		}
		$meta = wp_get_attachment_metadata( $before );
		if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
			$ratio = (int) $meta['width'] . ' / ' . (int) $meta['height'];
		}
	}
	if ( 'auto' !== $s['ratio'] ) {
		$ratio = str_replace( '-', ' / ', $s['ratio'] );
	}
	$style   = '--ba-ratio:' . $ratio . ';--ba-width:' . $s['thickness'] . 'px;--ba-size:' . $s['size'] . 'px;--ba-line:' . $s['line'] . ';--ba-color:' . $s['handle_color'] . ';--ba-fit:' . $s['fit'] . ';--ba-radius:' . $s['radius'] . 'px;--ba-border:' . $s['border'] . 'px solid ' . $s['border_color'] . ';--ba-pos:' . $s['start'] . '%';
	$classes = 'hibe-ba hibe-ba-' . $s['axis'] . ' hibe-ba-' . $s['handle'] . ( $s['shadow'] ? ' hibe-ba-shadow' : '' );
	$label   = __( 'Compare images', 'hib-before-after' ) . ' · ' . $a . ' / ' . $b;
	$out     = '<div class="' . esc_attr( $classes ) . '" style="' . esc_attr( $style ) . '" data-hover="' . (int) $s['hover'] . '" data-intro="' . (int) $s['intro'] . '">';
	$out    .= '<div class="hibe-ba-stage">';
	foreach ( $images as $i => $image ) {
		$out .= '<div class="hibe-ba-layer">' . $image . ( $s['labels'] ? '<span>' . esc_html( $i ? $b : $a ) . '</span>' : '' ) . '</div>';
	}
	$out .= '<div aria-hidden="true" class="hibe-ba-divider"><span><svg viewBox="0 0 32 32" width="32" height="32" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="' . ( 'grip' === $s['handle'] ? 'M10 9v14m6-14v14m6-14v14' : 'm11 10-6 6 6 6m10-12 6 6-6 6' ) . '"/></svg></span></div>';
	$out .= '<input class="hibe-ba-range" type="range" disabled dir="ltr" min="0" max="100" step="1" value="' . (int) $s['start'] . '" aria-label="' . esc_attr( $label ) . '" aria-orientation="' . esc_attr( $s['axis'] ) . '" data-before="' . esc_attr( $a ) . '" data-after="' . esc_attr( $b ) . '"></div>';
	if ( $s['demo'] ) {
		$out .= '<button hidden type="button" class="hibe-ba-play" data-play="' . esc_attr( __( 'Play comparison', 'hib-before-after' ) ) . '" data-pause="' . esc_attr( __( 'Pause comparison', 'hib-before-after' ) ) . '"></button>';
	}
	return $out . '</div>';
}
