<?php

declare(strict_types=1);

namespace Yard\Csp\Policies;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;
use Spatie\Csp\Scheme;
use Spatie\Csp\Value;

class Basic implements Preset
{
	public function configure(Policy $policy): void
	{
		$policy
			->add(Directive::BASE, Keyword::SELF)
			->add(Directive::CONNECT, Keyword::SELF)
			->add(Directive::DEFAULT, Keyword::SELF)
			->add(Directive::FONT, Keyword::SELF)
			->add(Directive::FORM_ACTION, Keyword::SELF)
			->add(Directive::IMG, Keyword::SELF)
			->add(Directive::MEDIA, Keyword::SELF)
			->add(Directive::OBJECT, Keyword::SELF)
			->add(Directive::SCRIPT, Keyword::SELF)
			->add(Directive::STYLE, Keyword::SELF)

			// Prevent clickjacking by not allowing page to be embedded
			->add(Directive::FRAME_ANCESTORS, Keyword::SELF)

			// GravityForms AJAX requires iframes of itself
			->add(Directive::FRAME, Keyword::SELF)

			// Allow iframes for recaptcha
			->add(Directive::FRAME, ['https://www.google.com/recaptcha/', 'https://recaptcha.google.com/recaptcha/',])

			// Allow embedded base64 encoded images and fonts
			->add(Directive::FONT, Scheme::DATA)
			->add(Directive::IMG, Scheme::DATA)
			->add(Directive::UPGRADE_INSECURE_REQUESTS, Value::NO_VALUE)

			// There's no filter for inline styles in WordPress
			->add(Directive::STYLE, Keyword::UNSAFE_INLINE)

			// Soundcloud embeds
			->add(Directive::FRAME, 'https://w.soundcloud.com')

			// Video embeds
			->add(
				Directive::FRAME,
				[
					'https://player.vimeo.com',
					'https://www.youtube.com',
					'https://www.youtube-nocookie.com',
				]
			)
			->add(
				Directive::IMG,
				[
					'https://img.youtube.com',
					'https://i.ytimg.com',
					'https://i.vimeocdn.com',
				]
			)

			// Gravatar
			->add(Directive::IMG, 'https://secure.gravatar.com')

			// Google Analytics 4
			->add(
				Directive::IMG,
				[
					'https://*.google-analytics.com',
					'https://*.googletagmanager.com',
				]
			)
			->add(
				Directive::CONNECT,
				[
					'https://*.google-analytics.com',
					'https://*.analytics.google.com',
					'https://*.googletagmanager.com',
				]
			)

			// Clarity
			->add(Directive::CONNECT, ['https://*.clarity.ms', 'https://c.bing.com'])
			->add(Directive::IMG, ['https://*.clarity.ms', 'https://c.bing.com'])

			// Monsido
			->add(Directive::IMG, 'https://tracking.monsido.com')
			->add(
				Directive::CONNECT,
				[
					'https://heatmaps.monsido.com',
					'https://pagecorrect.monsido.com',
				]
			)

			// Mijn virtuele gemeente assistent
			->add(
				Directive::CONNECT,
				[
					'wss://virtuele-gemeente-assistent.nl/',
					'https://virtuele-gemeente-assistent.nl/',
					'https://mijn.virtuele-gemeente-assistent.nl/',
				]
			)
			->add(
				Directive::STYLE,
				[
					'https://virtuele-gemeente-assistent.nl/',
					'https://mijn.virtuele-gemeente-assistent.nl/',
				]
			)
			->add(
				Directive::IMG,
				[
					'https://virtuele-gemeente-assistent.nl/',
					'https://mijn.virtuele-gemeente-assistent.nl/',
				]
			)

			// Font Awesome
			->add(
				Directive::CONNECT,
				[
					'https://ka-p.fontawesome.com',
					'https://kit.fontawesome.com',
				]
			)
			->add(
				Directive::STYLE,
				[
					'https://ka-p.fontawesome.com',
					'https://kit.fontawesome.com',
				]
			)
			->add(Directive::FONT, 'https://ka-p.fontawesome.com')

			// Google Fonts
			->add(Directive::FONT, 'https://fonts.gstatic.com')
			->add(Directive::STYLE, 'https://fonts.googleapis.com')
			->add(Directive::CONNECT, 'https://fonts.googleapis.com')

			// Adobe Fonts
			->add(Directive::FONT, 'https://use.typekit.net')
			->add(Directive::STYLE, 'https://*.typekit.net')

			// Google Translate
			->add(Directive::CONNECT, [
				'https://translate.googleapis.com',
				'https://translate-pa.googleapis.com',
			])
			->add(Directive::SCRIPT, [
				'https://translate.googleapis.com',
				'https://www.google.com',
			])
			->add(Directive::STYLE, 'https://www.gstatic.com')
			->add(Directive::IMG, [
				'https://www.gstatic.com',
				'https://www.google.com',
				'https://fonts.gstatic.com',
				'https://translate.googleapis.com',
				'https://translate.google.com',
			])
			->add(Directive::FRAME, 'https://translate.googleapis.com')

			// Google Maps
			->add(Directive::CONNECT, 'https://maps.googleapis.com')
			->add(Directive::IMG, [
				'https://maps.googleapis.com',
				'https://maps.gstatic.com',
			])

			// Siteimprove
			->add(Directive::CONNECT, ['https://contentassistant.eu.siteimprove.com', 'https://id.eu.siteimprove.com'])
			->add(Directive::IMG, 'https://*.global.siteimproveanalytics.io')

			// Used by PDC Leges & Verordeningen
			->add(Directive::STYLE, 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.18/themes/smoothness/jquery-ui.css')

			// ReadSpeaker
			->add(Directive::CONNECT, 'https://*.readspeaker.com')
			->add(Directive::STYLE, 'https://*.readspeaker.com')
			->add(Directive::SCRIPT, 'https://*.readspeaker.com')
			->add(Directive::IMG, 'https://cdn-eu.readspeaker.com')
			->add(Directive::FORM_ACTION, ['https://app-eu.readspeaker.com'])
			->add(Directive::FRAME, ['https://app-eu.readspeaker.com', 'https://media-eu.readspeaker.com'])
			->add(Directive::MEDIA, ['https://cdn-eu.readspeaker.com'])

			// Worldline payment provider/iDeal
			->add(Directive::FORM_ACTION, ['https://payment.direct.worldline-solutions.com', 'https://pay.ideal.nl'])

			// A11y Toolbar: Open Dyslexic font
			->add(
				Directive::STYLE,
				[
					'https://cdn.jsdelivr.net/gh/antijingoist/open-dyslexic@master/woff/OpenDyslexic-Regular.woff',
					'https://cdn.jsdelivr.net/gh/antijingoist/open-dyslexic@master/woff/OpenDyslexic-Bold.woff',
				]
			)
			->add(
				Directive::FONT,
				[
					'https://cdn.jsdelivr.net/gh/antijingoist/open-dyslexic@master/woff/OpenDyslexic-Regular.woff',
					'https://cdn.jsdelivr.net/gh/antijingoist/open-dyslexic@master/woff/OpenDyslexic-Bold.woff',
				]
			)

			// Used by Filebird
			->add(Directive::CONNECT, ['https://preview.ninjateam.org'])

			// Timeblockr
			->add(Directive::STYLE, ['https://*.timeblockr.com', 'https://*.timeblockr.cloud', 'https://*.api.timeblockr.cloud'])
			->add(Directive::FONT, ['https://*.timeblockr.com', 'https://*.timeblockr.cloud', 'https://*.api.timeblockr.cloud'])
			->add(Directive::CONNECT, ['https://*.timeblockr.com', 'https://*.timeblockr.cloud', 'https://*.api.timeblockr.cloud', 'wss://*.timeblockr.cloud'])
			->add(Directive::IMG, ['https://*.timeblockr.com', 'https://*.timeblockr.cloud', 'https://*.api.timeblockr.cloud'])

			// OpenKaarten plugins
			->add(Directive::IMG, 'https://*.tile.osm.org')
			->add(Directive::CONNECT, 'https://nominatim.openstreetmap.org')

			// PDOK / Leaflet maps (yard/wp-pdok) — keep versions in sync with that package's src/Leaflet/Assets.php
			->add(
				Directive::CONNECT,
				[
					'https://api.pdok.nl',
					'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
					'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js.map',
					'https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js',
					'https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js.map',
				]
			)
			->add(
				Directive::STYLE,
				[
					'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
					'https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css',
					'https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css',
				]
			)
			->add(
				Directive::IMG,
				[
					'https://service.pdok.nl',
					'https://unpkg.com/leaflet@1.9.4/dist/images/',
				]
			)

			// Tolkie
			->add(Directive::SCRIPT, 'https://app.tolkie.nl')
			->add(Directive::STYLE, ['https://app.tolkie.nl', 'https://cdn.tolkie.nl'])
			->add(Directive::FONT, 'https://app.tolkie.nl')
			->add(
				Directive::FRAME,
				[
					'https://app.tolkie.nl',
					'https://api.tolkie.nl',
				]
			)
			->add(
				Directive::CONNECT,
				[
					'https://app.tolkie.nl',
					'https://api.tolkie.nl',
				]
			)

			// CookieBot
			->add(Directive::FRAME, ['https://consentcdn.cookiebot.com', 'https://consentcdn.cookiebot.eu'])
			->add(Directive::CONNECT, ['https://consentcdn.cookiebot.com', 'https://consentcdn.cookiebot.eu'])
			->add(Directive::IMG, ['https://imgsct.cookiebot.com', 'https://imgsct.cookiebot.eu']);

		$ep = \wp_parse_url(env('EP_HOST', ''));
		if (is_array($ep) && 'https' === ($ep['scheme'] ?? '') && ! empty($ep['host'])) {
			$policy->add(
				Directive::CONNECT,
				'https://' . $ep['host'] . (isset($ep['port']) ? ':' . $ep['port'] : '')
			);
		}

		// Admin side requires unsafe-inline which doesn't work together with nonces or strict-dynamic
		if (is_admin()) {
			$policy->add(Directive::SCRIPT, Keyword::UNSAFE_INLINE);
		} else {
			// Propagate trust for scripts with a nonce
			// TODO: re-activate code when FacetWP registers scripts by WP practices
			// $policy->addNonce(Directive::SCRIPT);
			$policy->add(
				Directive::SCRIPT,
				[
					// Keyword::STRICT_DYNAMIC,
					Keyword::UNSAFE_INLINE,
					'https:',
				]
			);
		}

		// Only on development environments
		if (defined('WP_ENV') && in_array(WP_ENV, ['development', 'local'], true)) {
			$policy
				// Needed for react-refresh and other React frontend modules
				->add(Directive::SCRIPT, Keyword::UNSAFE_EVAL)

				// Needed for Vite development server
				->add(Directive::CONNECT, ['http://localhost:*', 'https://localhost:*', 'ws://localhost:*'])
				->add(Directive::SCRIPT, ['http://localhost:*', 'https://localhost:*', 'ws://localhost:*'])
				->add(Directive::IMG, ['http://localhost:*', 'https://localhost:*', 'ws://localhost:*'])
				->add(Directive::STYLE, ['http://localhost:*', 'https://localhost:*', 'ws://localhost:*'])
				->add(Directive::FONT, ['http://localhost:*', 'https://localhost:*', 'ws://localhost:*']);

			if (env('LANDO_REMOTE_ASSETS_URL')) {
				$policy->add(Directive::IMG, env('LANDO_REMOTE_ASSETS_URL'));
			}
		}
	}
}
