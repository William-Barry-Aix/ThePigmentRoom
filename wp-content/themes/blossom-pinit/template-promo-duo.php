<?php
/**
 * Template Name: Landing Promo Duo
 * Template Post Type: page
 *
 * @package Blossom_Pin
 */

get_header();

while ( have_posts() ) :
    the_post();

    $hero_fallback = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';

    $resolve_image_url = static function ( $meta_key, $fallback = '' ) {
        $value = get_post_meta( get_the_ID(), $meta_key, true );

        if ( empty( $value ) ) {
            return $fallback;
        }

        if ( is_numeric( $value ) ) {
            $url = wp_get_attachment_image_url( (int) $value, 'full' );
            if ( $url ) {
                return $url;
            }
        }

        if ( filter_var( $value, FILTER_VALIDATE_URL ) ) {
            return $value;
        }

        return $fallback;
    };

    $plugin_photos      = function_exists( 'blossom_pinit_get_photos' ) ? blossom_pinit_get_photos() : array();
    $resolve_promo_photo_url = static function ( $plugin_key, $meta_key, $fallback = '' ) use ( $plugin_photos, $resolve_image_url ) {
        if ( ! empty( $plugin_photos[ $plugin_key ] ) && filter_var( $plugin_photos[ $plugin_key ], FILTER_VALIDATE_URL ) ) {
            return $plugin_photos[ $plugin_key ];
        }

        return $resolve_image_url( $meta_key, $fallback );
    };

    $hero_image_url     = $resolve_promo_photo_url( 'hero_image', '_promo_duo_hero_image', $hero_fallback );
    $lipblush_image_url = $resolve_promo_photo_url( 'lipblush_image', '_promo_duo_lipblush_image' );
    $lashlift_image_url = $resolve_promo_photo_url( 'lashlift_image', '_promo_duo_lashlift_image' );
    $lipblush_before_url   = $resolve_promo_photo_url( 'lipblush_before_url', '_promo_duo_lipblush_before_image', $lipblush_image_url );
    $lipblush_after_url    = $resolve_promo_photo_url( 'lipblush_after_url', '_promo_duo_lipblush_after_image', $lipblush_image_url );
    $work_row1_left_url    = $resolve_promo_photo_url( 'work_row1_left_url', '_promo_duo_work_row1_left', $lipblush_image_url );
    $work_row1_right_url   = $resolve_promo_photo_url( 'work_row1_right_url', '_promo_duo_work_row1_right', $lipblush_image_url );
    $work_row2_wide_url    = $resolve_promo_photo_url( 'work_row2_wide_url', '_promo_duo_work_row2_wide', $lipblush_image_url );
    $work_row3_left_url    = $resolve_promo_photo_url( 'work_row3_left_url', '_promo_duo_work_row3_left', $lipblush_image_url );
    $work_row3_right_url   = $resolve_promo_photo_url( 'work_row3_right_url', '_promo_duo_work_row3_right', $lipblush_image_url );
    $work_row4_left_url    = $resolve_promo_photo_url( 'work_row4_left_url', '_promo_duo_work_row4_left', $lipblush_image_url );
    $work_row4_right_url   = $resolve_promo_photo_url( 'work_row4_right_url', '_promo_duo_work_row4_right', $lipblush_image_url );
    $work_row5_square_url  = $resolve_promo_photo_url( 'work_row5_square_url', '_promo_duo_work_row5_square', $lipblush_image_url );
    $work_row6_portrait_url = $resolve_promo_photo_url( 'work_row6_portrait_url', '_promo_duo_work_row6_portrait', $lipblush_image_url );
    $lashlift_before_1_url = $resolve_promo_photo_url( 'lashlift_before_1_url', '_promo_duo_lashlift_before_1_image', $lashlift_image_url );
    $lashlift_after_1_url  = $resolve_promo_photo_url( 'lashlift_after_1_url', '_promo_duo_lashlift_after_1_image', $lashlift_image_url );
    $lashlift_before_2_url = $resolve_promo_photo_url( 'lashlift_before_2_url', '_promo_duo_lashlift_before_2_image', $lashlift_image_url );
    $lashlift_after_2_url  = $resolve_promo_photo_url( 'lashlift_after_2_url', '_promo_duo_lashlift_after_2_image', $lashlift_image_url );
    $about_image_url       = $resolve_promo_photo_url( 'about_image_url', '_promo_duo_about_image', $hero_image_url );
    $about_secondary_image_url = $resolve_promo_photo_url( 'about_secondary_image_url', '_promo_duo_about_secondary_image', $about_image_url );
    $studio_image_url      = $resolve_promo_photo_url( 'studio_image_url', '_promo_duo_studio_image', $about_image_url );
    $studio_secondary_image_url = $resolve_promo_photo_url( 'studio_secondary_image_url', '_promo_duo_studio_secondary_image', $about_secondary_image_url );
    $studio_third_image_url = $resolve_promo_photo_url( 'studio_third_image_url', '_promo_duo_studio_third_image', $studio_secondary_image_url );
    ?>

    <?php
    if ( ! function_exists( 'blossom_pinit_render_promo_duo_styles' ) ) {
        function blossom_pinit_render_promo_duo_styles() {
            ?>
            <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=MuseoModerno:wght@400;500;600;700;800&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');

        .promo-duo-page {
            --promo-bg: #f6eee7;
            --promo-paper: #fff7f0;
            --promo-ink: #221414;
            --promo-accent: #c96b4c;
            --promo-accent-dark: #9a4328;
            --promo-border: rgba(34, 20, 20, 0.14);
            --promo-shadow: 0 22px 48px rgba(34, 20, 20, 0.14);
            background: transparent;
            color: var(--promo-ink);
            font-family: var(--primary-font);
            padding-bottom: 0;
        }

        #colophon {
            margin: 24px 0 0 !important;
        }

        #content {
            margin-bottom: 120px;
        }

        .promo-duo-wrap {
            width: min(1080px, calc(100% - 32px));
            margin: 0 auto;
            display: grid;
            gap: 42px;
        }

        .promo-hero {
            position: relative;
            width: 100%;
            min-height: clamp(280px, 52vw, 520px);
            border-radius: 0;
            overflow: visible;
            box-shadow: var(--promo-shadow);
            background: linear-gradient(145deg, #d9a18e, #5e2c1f);
        }

        .promo-hero::after {
            display: none;
        }

        .promo-hero-media {
            position: absolute;
            inset: 0;
            z-index: 1;
            background-size: cover;
            background-position: center;
            transform: scale(1.08);
            transform-origin: center;
        }

        .promo-hero-title {
            position: absolute;
            z-index: 3;
            left: 24px;
            right: 24px;
            top: 24px;
            margin: 0;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            font-family: 'Bebas Neue', var(--secondary-font), sans-serif !important;
            font-size: clamp(1.2rem, 3.8vw, 3.4rem);
            font-weight: 300 !important;
            line-height: 0.95;
            white-space: nowrap;
            max-width: calc(100% - 48px);
            text-align: right;
        }

        .promo-kicker {
            text-align: center;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.24em;
            font-size: clamp(0.85rem, 1.7vw, 1.05rem);
            font-weight: 700;
        }

        .promo-work-intro {
            display: grid;
            gap: 12px;
            text-align: center;
            margin: 0;
            width: 100%;
            max-width: 100%;
        }

        .promo-work-divider {
            width: min(96px, 18vw);
            margin: 20px auto;
            border: 0;
            height: 1px;
            background: #7b391a;
            opacity: 0.95;
        }

        .promo-work-title,
        .promo-work-subtitle,
        .promo-work-tagline {
            margin: 0;
            text-transform: uppercase;
        }

        .promo-work-title {
            font-family: 'Poppins', var(--secondary-font), sans-serif !important;
            letter-spacing: 0.08em;
            font-size: clamp(1.8rem, 3.8vw, 2.8rem);
            line-height: 1;
            color: #4b1a06;
        }

        .promo-work-subtitle {
            font-size: clamp(1rem, 2.1vw, 1.25rem);
            letter-spacing: 0.18em;
            font-weight: 700;
            color: #4b1a06;
        }

        .promo-work-tagline {
            font-size: clamp(0.9rem, 1.8vw, 1.05rem);
            letter-spacing: 0.13em;
            font-weight: 600;
            opacity: 0.9;
            color: #4b1a06;
        }

        .promo-work-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            color: #7b391a;
        }

        .promo-work-row-title {
            margin: 0;
            text-transform: uppercase;
            font-family: 'Poppins', var(--secondary-font), sans-serif !important;
            font-size: clamp(1.15rem, 2.3vw, 1.5rem);
            letter-spacing: 0.06em;
            white-space: nowrap;
            color: #4b1a06;
        }

        .promo-work-intro h2,
        .promo-work-intro h3 {
            font-family: 'Poppins', var(--secondary-font), sans-serif !important;
        }

        .promo-work-row-text {
            margin: 0;
            font-size: clamp(0.95rem, 1.9vw, 1.1rem);
            letter-spacing: 0.03em;
            white-space: nowrap;
        }

        .promo-work-row-separator {
            flex: 1;
            min-width: 70px;
            height: 1px;
            background: #7b391a;
            opacity: 0.95;
        }

        .promo-work-row-lash {
            align-items: flex-start;
            gap: 16px;
            margin: 36px 0 0;
            --lash-title-height: clamp(1.4rem, 2.4vw, 1.85rem);
        }

        .promo-work-row-lip {
            align-items: flex-start;
            gap: 16px;
            margin: 10px 0 0;
            --lip-title-height: clamp(1.4rem, 2.4vw, 1.85rem);
        }

        .promo-work-row-title-wrap {
            display: grid;
            gap: 2px;
            justify-items: start;
            min-width: max-content;
        }

        .promo-work-row-subtext {
            margin: 0;
            font-size: clamp(0.82rem, 1.7vw, 0.96rem);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-weight: 600;
            white-space: nowrap;
        }

        .promo-work-row-lash .promo-work-row-title {
            line-height: var(--lash-title-height);
        }

        .promo-work-row-subtext-below {
            margin: -20px 0 0;
            width: 100%;
            text-align: left;
        }

        .promo-work-row-lip .promo-work-row-title {
            line-height: var(--lip-title-height);
        }

        .promo-work-row-lash .promo-work-row-text {
            white-space: normal;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: visible;
            max-width: 24ch;
            font-size: clamp(0.5rem, 0.82vw, 0.62rem);
            letter-spacing: 0.01em;
            text-transform: uppercase;
            text-align: left;
            margin-top: 0;
            margin-bottom: 0;
            min-height: var(--lash-title-height);
            line-height: 1.15;
            align-self: flex-start;
        }

        .promo-work-row-lip .promo-work-row-text {
            white-space: normal;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: visible;
            max-width: 24ch;
            font-size: clamp(0.5rem, 0.82vw, 0.62rem);
            letter-spacing: 0.01em;
            text-transform: uppercase;
            text-align: left;
            margin-top: 0;
            margin-bottom: 0;
            min-height: var(--lip-title-height);
            line-height: 1.15;
            align-self: flex-start;
        }

        .promo-work-row-lash .promo-work-row-separator,
        .promo-work-row-lip .promo-work-row-separator {
            position: relative;
            align-self: stretch;
            height: auto;
            background: transparent;
        }

        .promo-work-row-lash .promo-work-row-separator::before,
        .promo-work-row-lip .promo-work-row-separator::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            transform: translateY(-50%);
            background: #7b391a;
            opacity: 0.95;
        }

        .promo-work-gallery {
            display: flex;
            width: 100vw;
            max-width: 100vw;
            min-width: 0;
            gap: 14px;
            margin: 0 calc(50% - 50vw);
        }

        .promo-work-row + .promo-work-gallery,
        .promo-work-row + .promo-work-lines {
            margin-top: 12px;
        }

        .promo-work-row + .promo-work-gallery {
            margin-bottom: 12px;
        }

        .promo-work-row + .promo-work-lines {
            margin-bottom: 12px;
        }

        .promo-work-shot {
            position: relative;
            margin: 0;
            flex: 1 1 0;
            min-width: 0;
            aspect-ratio: 152 / 202;
            max-width: 100%;
            box-sizing: border-box;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(123, 57, 26, 0.28);
            box-shadow: 0 10px 22px rgba(34, 20, 20, 0.12);
            background: linear-gradient(145deg, #e5c1b2, #c9927b);
        }

        .promo-work-shot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .promo-work-badge {
            position: absolute;
            bottom: 8px;
            left: 8px;
            z-index: 2;
            margin: 0;
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(255, 247, 240, 0.85);
            color: #4e1c06;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.66rem;
            font-weight: 700;
            line-height: 1;
        }

        .promo-work-lines-lash .promo-work-badge {
            top: 8px;
            bottom: auto;
        }

        .promo-work-lines {
            display: grid;
            gap: 14px;
            width: 100vw;
            max-width: 100vw;
            min-width: 0;
            margin: 0 calc(50% - 50vw);
        }

        @media only screen and (min-width: 901px) {
            .promo-work-gallery,
            .promo-work-lines {
                width: 75vw;
                max-width: 75vw;
                margin-left: calc(50% - 37.5vw);
                margin-right: calc(50% - 37.5vw);
            }
        }

        @media only screen and (min-width: 1441px) {
            .promo-work-gallery,
            .promo-work-lines {
                width: 50vw;
                max-width: 50vw;
                margin-left: calc(50% - 25vw);
                margin-right: calc(50% - 25vw);
            }
        }

        .promo-work-intro > .promo-work-lines:last-of-type {
            margin-bottom: 28px;
        }

        .promo-work-line {
            display: flex;
            gap: 14px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin: 0;
        }

        .promo-work-line.two-portrait .promo-work-line-shot {
            flex: 1 1 0;
            min-width: 0;
            aspect-ratio: 152 / 202;
        }

        .promo-work-line.two-landscape-small .promo-work-line-shot {
            flex: 1 1 0;
            min-width: 0;
            aspect-ratio: 157 / 130;
        }

        .promo-work-line.one-landscape .promo-work-line-shot {
            width: 100%;
            aspect-ratio: 202 / 152;
        }

        .promo-work-line.one-square {
            justify-content: stretch;
        }

        .promo-work-line.one-square .promo-work-line-shot {
            width: 100%;
            max-width: 100%;
            aspect-ratio: 1 / 1;
        }

        .promo-work-line.one-portrait {
            justify-content: stretch;
        }

        .promo-work-line.one-portrait .promo-work-line-shot {
            width: 100%;
            max-width: 100%;
            aspect-ratio: 152 / 202;
        }

        .promo-work-line-shot {
            position: relative;
            margin: 0;
            max-width: 100%;
            box-sizing: border-box;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(123, 57, 26, 0.28);
            box-shadow: 0 10px 22px rgba(34, 20, 20, 0.12);
            background: linear-gradient(145deg, #e5c1b2, #c9927b);
        }

        .promo-work-line-shot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .promo-work-cta {
            display: inline-flex;
            justify-self: center;
            align-items: center;
            margin: 16px 0 18px;
            padding: 12px 26px;
            border: 1px solid #7b391a;
            border-radius: 999px;
            background: #7b391a;
            color: #fbeee9;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            text-decoration: none;
            line-height: 1;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .promo-work-cta:hover,
        .promo-work-cta:focus-visible {
            background: #fbeee9;
            color: #7b391a;
        }

        .promo-coupon-dialog {
            width: min(440px, calc(100% - 32px));
            box-sizing: border-box;
            padding: 32px;
            border: 1px solid #7b391a;
            border-radius: 22px;
            background: #fff7f0;
            color: #4e1c06;
            text-align: center;
        }

        .promo-coupon-dialog::backdrop {
            background: rgba(34, 20, 20, 0.65);
        }

        .promo-coupon-dialog h2 {
            margin: 0 0 16px;
            padding: 0 24px;
            color: inherit;
        }

        .promo-coupon-dialog p {
            margin: 0 0 24px;
        }

        .promo-coupon-code {
            display: inline-block;
            color: #c6a15b;
        }

        @supports ((-webkit-background-clip: text) or (background-clip: text)) {
            .promo-coupon-code.is-shimmering {
                background: linear-gradient(110deg, #c6a15b 35%, #e8cf99 43%, #fffdf4 50%, #e8cf99 57%, #c6a15b 65%);
                background-size: 300% 100%;
                background-position: 100% 50%;
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                animation: promo-coupon-code-shimmer 600ms ease-in-out;
            }
        }

        @keyframes promo-coupon-code-shimmer {
            to {
                background-position: 0 50%;
            }
        }

        .promo-coupon-dialog .promo-coupon-close {
            position: absolute;
            top: 10px;
            right: 12px;
            padding: 4px 8px;
            border: 0;
            background: transparent;
            color: #4e1c06;
            font-size: 28px;
            line-height: 1;
            cursor: pointer;
        }

        .promo-coupon-dialog .promo-coupon-status {
            margin: 16px 0 0;
        }

        .promo-coupon-dialog .promo-coupon-status:empty {
            display: none;
        }

        .promo-coupon-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .promo-coupon-actions .promo-work-cta {
            margin: 0;
        }

        .promo-coupon-continue {
            align-self: stretch;
            justify-content: center;
        }

        .promo-coupon-copy {
            position: relative;
            overflow: hidden;
        }

        .promo-coupon-copy:not(.is-copied) {
            background: #c6a15b;
            border-color: #c6a15b;
            color: #fffaf0;
        }

        .promo-coupon-copy.is-copied {
            border-color: transparent;
            background: transparent;
            color: #c6a15b;
            cursor: default;
        }

        .promo-coupon-copy.is-shimmering {
            background: #c6a15b;
            border-color: #c6a15b;
            color: #fffaf0;
        }

        .promo-coupon-copy::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 35%, rgba(255, 234, 187, 0.18) 43%, rgba(255, 253, 244, 0.55) 50%, rgba(255, 232, 179, 0.18) 57%, transparent 65%);
            transform: translateX(-125%);
            pointer-events: none;
        }

        .promo-coupon-copy.is-shimmering::after {
            animation: promo-coupon-shimmer 600ms ease-in-out;
        }

        @keyframes promo-coupon-shimmer {
            to {
                transform: translateX(125%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .promo-coupon-copy {
                transition: none;
            }

            .promo-coupon-copy.is-shimmering::after {
                animation: none;
            }

            .promo-coupon-code.is-shimmering {
                animation: none;
                background: none;
                color: #c6a15b;
            }
        }

        .promo-about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 18px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin: 0;
        }

        .promo-about-photo {
            margin: 0;
            width: 100%;
            aspect-ratio: 161 / 241;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(123, 57, 26, 0.28);
            box-shadow: 0 10px 22px rgba(34, 20, 20, 0.12);
            background: linear-gradient(145deg, #e5c1b2, #c9927b);
        }

        .promo-about-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .promo-about-text {
            margin: 0;
            text-align: left;
            line-height: 1.6;
            font-size: clamp(1rem, 2vw, 1.15rem);
        }

        .promo-about-content-reverse {
            grid-template-columns: 1fr 1fr;
        }

        .promo-about-photo-landscape {
            width: 100%;
            justify-self: stretch;
            aspect-ratio: 189 / 168;
        }

        .promo-about-photo-landscape img {
            width: 100%;
            height: 100%;
        }

        .promo-about-photo.studio-first-image {
            aspect-ratio: 165 / 220;
        }

        .promo-about-photo.studio-second-image {
            aspect-ratio: 167 / 223;
        }

        .promo-about-photo.studio-third-image {
            aspect-ratio: 168 / 223;
        }

        .promo-shop-address {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 100%;
            margin: 0;
        }

        .promo-shop-address-line {
            flex: 1;
            min-width: 40px;
            border: 0;
            border-top: 1px solid #7b391a;
            margin: 0;
            opacity: 0.9;
        }

        .promo-shop-address-text {
            margin: 0;
            text-align: center;
            color: #7b391a;
            line-height: 1.45;
            font-size: clamp(0.98rem, 1.9vw, 1.12rem);
            white-space: nowrap;
        }

        .promo-full-map-section {
            width: 100vw;
            max-width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding-top: 0;
            overflow: hidden;
        }

        .promo-full-map-wrap {
            overflow: hidden;
            border: 0;
            border-radius: 0;
            box-shadow: 0 14px 40px rgba(123, 57, 26, 0.12);
            background: #fff;
        }

        .promo-full-map-wrap iframe {
            display: block;
            width: 100%;
            height: 420px;
            border: 0;
            -webkit-filter: none;
            filter: none;
        }

        .promo-footer-insert {
            margin: 0;
            background: var(--promo-bg, #f6eee7);
        }

        .promo-footer-insert > section {
            padding-top: 12px;
            padding-right: 0;
            padding-bottom: 0;
            padding-left: 0;
        }

        .promo-duo-bands {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: var(--promo-shadow);
            border: 1px solid var(--promo-border);
            position: relative;
        }

        .promo-duo-band {
            grid-column: 1;
            margin: 0;
            padding: clamp(16px, 2.4vw, 24px) clamp(18px, 3vw, 34px);
            text-align: center;
            font-size: clamp(1rem, 2.1vw, 1.18rem);
            line-height: 1.5;
        }

        .promo-duo-band-light {
            grid-row: 1;
            background: #c8dede;
            color: var(--promo-ink);
            font-family: 'MuseoModerno', var(--primary-font), sans-serif;
        }

        .promo-duo-band-dark {
            grid-row: 2;
            background: #4e1c06;
            color: #fff;
            font-family: 'Poppins', var(--secondary-font), sans-serif;
        }

        .promo-duo-band-light .promo-duo-band-title {
            font-family: 'MuseoModerno', var(--primary-font), sans-serif;
            color: #4e1c06;
            font-size: clamp(3.4rem, 8.4vw, 6.4rem);
            font-weight: 800;
            font-style: italic;
            line-height: 0.9;
        }

        .promo-duo-band-dark .promo-duo-band-title {
            font-family: 'Poppins', var(--secondary-font), sans-serif;
        }

        .promo-duo-band-title {
            display: block;
            font-family: var(--secondary-font);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: clamp(1.35rem, 3vw, 2rem);
            line-height: 1;
            margin-bottom: 6px;
        }

        .promo-duo-bands .promo-price-ribbon {
            position: relative;
            background: #fff7f0;
            color: #4e1c06;
            border: 2px solid #4e1c06;
            grid-column: 1;
            grid-row: 2;
            align-self: start;
            justify-self: center;
            right: auto;
            bottom: auto;
            left: auto;
            transform: translateY(-50%);
        }

        .promo-duo-bands .promo-price-was {
            opacity: 1;
            text-decoration-color: currentColor;
        }

        .promo-duo-bands .promo-duo-band-light {
            padding-bottom: 56px;
        }

        .promo-duo-bands .promo-duo-band-dark {
            padding-top: 56px;
        }

        .promo-offer-detail-text {
            grid-column: 1 / -1;
            grid-row: 2;
            margin: 0;
            padding: 56px clamp(20px, 3vw, 32px) 24px;
            line-height: 1.6;
            font-size: clamp(0.98rem, 1.9vw, 1.12rem);
            color: #4e1c06;
        }

        .promo-offer {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid var(--promo-border);
            border-radius: 28px;
            overflow: visible;
            background: var(--promo-paper);
            box-shadow: var(--promo-shadow);
            margin-bottom: 16px;
        }

        .promo-offer,
        .promo-offer .promo-description,
        .promo-offer .promo-price-ribbon,
        .promo-offer .promo-price-now,
        .promo-offer .promo-price-was {
            font-family: 'MuseoModerno', var(--primary-font), sans-serif;
        }

        .promo-offer .promo-media {
            grid-column: 1;
            grid-row: 1;
        }

        .promo-offer .promo-copy {
            grid-column: 2;
            grid-row: 1;
        }

        .promo-offer.reverse .promo-media {
            grid-column: 2;
        }

        .promo-offer.reverse .promo-copy {
            grid-column: 1;
        }

        .promo-media {
            min-height: 280px;
            background: linear-gradient(145deg, #b26f5c, #6f3a2f);
        }

        .promo-offer-lipblush .promo-media {
            width: 100%;
            min-height: 0;
            aspect-ratio: 180 / 120;
            align-self: start;
        }

        .promo-offer-lashlift .promo-media {
            width: 100%;
            min-height: 0;
            aspect-ratio: 180 / 120;
            align-self: start;
        }

        .promo-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .promo-copy {
            padding: clamp(24px, 4vw, 44px);
            padding-bottom: 56px;
            display: grid;
            align-content: center;
            gap: 14px;
        }

        .promo-offer.reverse .promo-copy {
            text-align: right;
            justify-items: end;
        }

        .promo-offer-lashlift .promo-copy {
            text-align: right;
            justify-items: end;
        }

        .promo-title {
            margin: 0;
            font-family: 'MuseoModerno', var(--primary-font), sans-serif;
            font-size: clamp(2rem, 4.1vw, 3.5rem);
            line-height: 0.95;
            text-transform: uppercase;
            color: #4e1c06;
        }

        .promo-offer-lipblush .promo-title {
            border-radius: 8px;
            display: inline-block;
        }

        .promo-offer-lashlift .promo-title {
            color: #4e1c06;
        }

        .promo-description {
            margin: 0;
            font-size: clamp(1rem, 2.2vw, 1.2rem);
            line-height: 1.55;
            max-width: 36ch;
            color: #4e1c06;
        }

        .promo-offer.reverse .promo-description {
            margin-left: auto;
        }

        .promo-offer-lashlift .promo-description {
            margin-left: auto;
            text-align: right;
        }

        .promo-price-ribbon {
            margin: 0;
            width: fit-content;
            background: #4e1c06;
            color: #fff;
            border: 1px solid var(--promo-border);
            border-radius: 16px;
            box-shadow: 0 12px 26px rgba(34, 20, 20, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            position: absolute;
            right: -18px;
            bottom: -40px;
            z-index: 3;
        }

        .promo-offer .promo-price-ribbon {
            position: static;
            grid-column: 2;
            grid-row: 2;
            align-self: start;
            justify-self: center;
            margin: 0;
            transform: translateY(-50%);
        }

        .promo-offer.reverse .promo-price-ribbon {
            grid-column: 1;
        }

        .promo-price-now {
            font-size: clamp(1.6rem, 5vw, 2.4rem);
            font-weight: 800;
            line-height: 1;
        }

        .promo-price-was {
            font-size: clamp(1rem, 2.4vw, 1.2rem);
            opacity: 0.75;
            text-decoration: line-through;
            text-decoration-thickness: 2px;
            text-decoration-color: rgba(255, 255, 255, 0.6);
        }

        @media only screen and (max-width: 900px) {
            .promo-duo-wrap {
                gap: 30px;
                width: min(1080px, calc(100% - 4px));
            }

            .promo-hero-title {
                left: 16px;
                top: 16px;
                right: 16px;
                font-size: clamp(0.95rem, 7.2vw, 2.4rem);
            }

            .promo-offer,
            .promo-offer.reverse {
                grid-template-columns: 1fr;
            }

            .promo-offer .promo-media {
                grid-column: 1;
                grid-row: 1;
            }

            .promo-offer.reverse .promo-media {
                grid-column: 1;
            }

            .promo-offer .promo-copy {
                grid-column: 1;
                grid-row: 2;
            }

            .promo-offer.reverse .promo-copy {
                grid-column: 1;
                grid-row: 2;
            }

            .promo-offer-detail-text,
            .promo-offer .promo-price-ribbon {
                grid-row: 3;
            }

            .promo-offer-detail-text {
                border-top: 1px solid #cb852fe3;
            }

            .promo-offer .promo-price-ribbon,
            .promo-offer.reverse .promo-price-ribbon {
                grid-column: 1 / -1;
            }

            .promo-offer .promo-price-ribbon {
                justify-self: end;
                margin-right: calc((100% - 100vw) / 2);
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }

            .promo-offer.reverse .promo-price-ribbon {
                justify-self: start;
                margin-right: 0;
                margin-left: calc((100% - 100vw) / 2);
                border-radius: 0 16px 16px 0;
            }

            .promo-offer.reverse .promo-copy {
                text-align: left;
                justify-items: start;
            }

            .promo-offer.reverse .promo-description {
                text-align: left;
                margin-left: 0;
            }

            .promo-offer .promo-copy {
                text-align: left;
                justify-items: start;
            }

            .promo-offer .promo-description {
                text-align: left;
                margin-left: 0;
            }

            .promo-duo-band {
                text-align: left;
                padding: 14px 16px;
            }

            .promo-price-ribbon {
                width: fit-content;
                max-width: none;
                padding: 10px 18px;
                justify-content: flex-start;
                gap: 10px;
            }

            .promo-hero-title {
                max-width: calc(100% - 32px);
                line-height: 0.95;
            }

            .promo-work-row {
                flex-wrap: wrap;
                justify-content: center;
            }

            .promo-work-row-separator {
                flex-basis: 100%;
            }

            .promo-work-row-lash {
                flex-wrap: nowrap;
                justify-content: flex-start;
                align-items: flex-start;
                gap: 8px;
            }

            .promo-work-row-lip {
                flex-wrap: nowrap;
                justify-content: flex-start;
                align-items: flex-start;
                gap: 8px;
            }

            .promo-work-row-lash .promo-work-row-separator {
                flex-basis: auto;
                min-width: 34px;
                align-self: stretch;
            }

            .promo-work-row-lip .promo-work-row-separator {
                flex-basis: auto;
                min-width: 34px;
                align-self: stretch;
            }

            .promo-work-gallery {
                width: 100vw;
                max-width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding-left: 2px;
                padding-right: 2px;
                box-sizing: border-box;
                gap: 10px;
            }

            .promo-work-lines {
                width: 100vw;
                max-width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding-left: 2px;
                padding-right: 2px;
                box-sizing: border-box;
            }

            .promo-work-line {
                gap: 10px;
            }

            .promo-work-line.one-square .promo-work-line-shot,
            .promo-work-line.one-portrait .promo-work-line-shot {
                width: 100%;
            }

            .promo-about-content {
                gap: 10px;
            }

            .promo-about-content-reverse {
                grid-template-columns: 1fr 1fr;
            }

            .promo-shop-address {
                gap: 10px;
            }

            .promo-shop-address-text {
                white-space: normal;
            }

            .promo-full-map-section {
                padding-top: 0;
            }

            .promo-full-map-wrap iframe {
                height: 280px;
            }
        }
            </style>
            <?php
        }
    }

    blossom_pinit_render_promo_duo_styles();
    ?>

    <main id="main" class="site-main promo-duo-page">
        <div class="promo-duo-wrap">
            <section class="promo-hero" aria-label="Question promo duo">
                <?php if ( $hero_image_url ) : ?>
                    <div class="promo-hero-media" style="background-image: url('<?php echo esc_url( $hero_image_url ); ?>');"></div>
                <?php endif; ?>
                <h1 class="promo-hero-title">Plutôt cils ou lèvres ?</h1>
            </section>

            <p class="promo-kicker">RESERVEZ VOTRE PLACE AVANT LES FÊTES</p>

            <section class="promo-offer promo-offer-lipblush" aria-label="Offre Lipblush">
                <div class="promo-media">
                    <?php if ( $lipblush_image_url ) : ?>
                        <img src="<?php echo esc_url( $lipblush_image_url ); ?>" alt="Lipblush" loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="promo-copy">
                    <h2 class="promo-title">Lipblush</h2>
                    <p class="promo-description">des lèvres délicatement rosées au contour défini</p>
                </div>
                <p class="promo-offer-detail-text">Technique de maquillage semi permanent qui rehausse la couleur des lèvres, redéfinit les contours et les rend plus uniformes. Un effet bonne mine sans maquillage quotidien.</p>
                <p class="promo-price-ribbon" aria-label="Prix Lipblush">
                    <span class="promo-price-now">500$</span>
                    <span class="promo-price-was">550$</span>
                </p>
            </section>

            <section class="promo-offer promo-offer-lashlift reverse" aria-label="Offre Lash lift coréen">
                <div class="promo-media">
                    <?php if ( $lashlift_image_url ) : ?>
                        <img src="<?php echo esc_url( $lashlift_image_url ); ?>" alt="Lash lift coréen" loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="promo-copy">
                    <h2 class="promo-title">Lash lift coréen</h2>
                    <p class="promo-description">un regard ouvert et des cils qui semblent plus longs</p>
                </div>
                <p class="promo-offer-detail-text">Rehaussement de cils nouvelle génération plus doux et plus avancé . Il ouvre le regard, recourbe et colore vos cils naturels en profondeur pour un résultat impeccable à chaque matin.</p>
                <p class="promo-price-ribbon" aria-label="Prix Lash lift coréen">
                    <span class="promo-price-was">110$</span>
                    <span class="promo-price-now">90$</span>
                </p>
            </section>

            <section class="promo-duo-bands" aria-label="Informations duo">
                <p class="promo-duo-band promo-duo-band-light">
                    <span class="promo-duo-band-title">LE DUO</span>
                    Le parfait combo pour sublimer votre beauté.
                </p>
                <p class="promo-duo-band promo-duo-band-dark">
                    Choisissez les deux et profitez de votre retouche Lip Blush incluse (valeur de 50 $)
                </p>                
                <p class="promo-price-ribbon" aria-label="Prix Duo">
                    <span class="promo-price-now">540$</span>
                    <span class="promo-price-was">660$</span>
                </p>
            </section>

            <a class="promo-work-cta" href="<?php echo esc_url( home_url( '/reservation/' ) ); ?>"><?php the_text( 'book_appointment' ); ?></a>

            <?php
            blossom_pinit_render_promo_duo_landing_tail(
                array(
                    'lipblush_before_url'       => $lipblush_before_url,
                    'lipblush_after_url'        => $lipblush_after_url,
                    'work_row1_left_url'        => $work_row1_left_url,
                    'work_row1_right_url'       => $work_row1_right_url,
                    'work_row2_wide_url'        => $work_row2_wide_url,
                    'work_row3_left_url'        => $work_row3_left_url,
                    'work_row3_right_url'       => $work_row3_right_url,
                    'work_row4_left_url'        => $work_row4_left_url,
                    'work_row4_right_url'       => $work_row4_right_url,
                    'work_row5_square_url'      => $work_row5_square_url,
                    'work_row6_portrait_url'    => $work_row6_portrait_url,
                    'lashlift_before_1_url'     => $lashlift_before_1_url,
                    'lashlift_after_1_url'      => $lashlift_after_1_url,
                    'lashlift_before_2_url'     => $lashlift_before_2_url,
                    'lashlift_after_2_url'      => $lashlift_after_2_url,
                    'about_image_url'           => $about_image_url,
                    'about_secondary_image_url' => $about_secondary_image_url,
                    'studio_image_url'          => $studio_image_url,
                    'studio_secondary_image_url' => $studio_secondary_image_url,
                    'studio_third_image_url'    => $studio_third_image_url,
                )
            );
            ?>

<dialog class="promo-coupon-dialog" aria-labelledby="promo-coupon-title" aria-describedby="promo-coupon-message"
    data-booking-url="<?php echo esc_url( blossom_pinit_get_booking_url() ); ?>"
    data-reservation-url="<?php echo esc_url( home_url( '/reservation/' ) ); ?>">
    <button type="button" class="promo-coupon-close" aria-label="Fermer">&times;</button>
    <h2 id="promo-coupon-title">Votre offre vous attend</h2>
    <p id="promo-coupon-message">N'oubliez pas d'utiliser le code coupon <strong class="promo-coupon-code">cb852fe3</strong> lors de votre réservation.</p>
    <div class="promo-coupon-actions">
        <button type="button" class="promo-work-cta promo-coupon-copy" aria-live="polite">Copier</button>
        <a class="promo-work-cta promo-coupon-continue" href="<?php echo esc_url( blossom_pinit_get_booking_url() ); ?>">Continuer</a>
    </div>
    <p class="promo-coupon-status" role="status" aria-live="polite"></p>
</dialog>
<script>
    (function () {
        var dialog = document.querySelector('.promo-coupon-dialog');
        var continueLink = dialog.querySelector('.promo-coupon-continue');
        var copyButton = dialog.querySelector('.promo-coupon-copy');
        var couponCode = dialog.querySelector('.promo-coupon-code');
        var copyStatus = dialog.querySelector('.promo-coupon-status');
        var copyAttempt = 0;
        var bookingUrls = [dialog.dataset.bookingUrl, dialog.dataset.reservationUrl].map(function (url) {
            return new URL(url, window.location.href);
        });

        document.addEventListener('click', function (event) {
            var link = event.target.closest('a[href]');
            if (!link || dialog.contains(link) || event.defaultPrevented || event.button !== 0 ||
                event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.hasAttribute('download')) {
                return;
            }

            var destination = new URL(link.href, window.location.href);
            var isBookingLink = bookingUrls.some(function (bookingUrl) {
                if (destination.origin !== bookingUrl.origin ||
                    destination.pathname.replace(/\/+$/, '') !== bookingUrl.pathname.replace(/\/+$/, '')) {
                    return false;
                }

                return Array.from(bookingUrl.searchParams).every(function (param) {
                    return destination.searchParams.getAll(param[0]).indexOf(param[1]) !== -1;
                });
            });
            if (!isBookingLink) {
                return;
            }

            if (typeof dialog.showModal !== 'function') {
                window.alert(document.getElementById('promo-coupon-message').textContent);
                return;
            }

            continueLink.href = link.href;
            continueLink.target = link.target;
            continueLink.rel = link.rel;
            copyAttempt += 1;
            copyButton.textContent = 'Copier';
            copyButton.classList.remove('is-copied', 'is-shimmering');
            couponCode.classList.remove('is-shimmering');
            copyButton.disabled = false;
            copyStatus.textContent = '';
            dialog.showModal();
            event.preventDefault();
        });

        copyButton.addEventListener('click', function () {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                copyButton.classList.remove('is-shimmering');
                couponCode.classList.remove('is-shimmering');
                void copyButton.offsetWidth;
                copyButton.classList.add('is-shimmering');
                couponCode.classList.add('is-shimmering');
            }

            var attempt = ++copyAttempt;
            copyButton.textContent = 'Copier';
            copyButton.classList.remove('is-copied');
            if (!navigator.clipboard || !navigator.clipboard.writeText) {
                copyStatus.textContent = 'Impossible de copier automatiquement. Sélectionnez et copiez le code affiché.';
                return;
            }

            copyButton.disabled = true;
            navigator.clipboard.writeText(couponCode.textContent).then(function () {
                if (attempt !== copyAttempt) {
                    return;
                }
                copyButton.textContent = 'Copié !';
                copyButton.classList.add('is-copied');
                copyStatus.textContent = '';
            }, function () {
                if (attempt !== copyAttempt) {
                    return;
                }
                copyButton.disabled = false;
                copyStatus.textContent = 'Impossible de copier automatiquement. Sélectionnez et copiez le code affiché.';
            });
        });

        function clearCopyShimmer(event) {
            if (event.animationName === 'promo-coupon-shimmer' && event.pseudoElement === '::after') {
                copyButton.classList.remove('is-shimmering');
                couponCode.classList.remove('is-shimmering');
            }
        }

        copyButton.addEventListener('animationend', clearCopyShimmer);
        copyButton.addEventListener('animationcancel', function (event) {
            if (!dialog.open || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                clearCopyShimmer(event);
            }
        });

        dialog.querySelector('.promo-coupon-close').addEventListener('click', function () {
            dialog.close();
        });
    }());
</script>

<?php
endwhile;
?>

</div><!-- #primary -->

<?php
get_footer();
