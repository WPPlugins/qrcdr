=== QRcdr – Frontend Generator for Custom and Dynamic QR Codes ===

Author: Nicola Franchini
Version: 1.2.8
Stable tag: 1.2.8
Tested up to: 7.2
Contributors: nicolafranchini
Tags: saas, qr code, qr code generator, dynamic qr code, qrcode
Requires at least: 5.8
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://www.paypal.com/donate/?hosted_button_id=4HM5UWZTNBNJQ

Give your visitors a frontend QR code generator. Custom colors, logos, 14+ data types, PNG, SVG and PDF export. Dynamic codes and analytics with PRO.

== Description ==

**QRcdr** integrates a complete, intuitive QR code generator into your WordPress site’s frontend. It enables your visitors to create, customize, and download their own static QR codes without leaving your page, turning your website into a practical digital utility.

The plugin is designed for seamless configuration using a **native Gutenberg block**. From the editor, you can decide which services to offer (URL, Wi-Fi, vCard, etc.), set default colors, and manage the generator's layout to match your site's brand identity.

While the free version provides a powerful tool for generating high-quality static codes, **QRcdr PRO** unlocks advanced marketing features such as dynamic QR codes, scan analytics, and a full subscription system (SaaS).

👉 [Try the online demo and see it in action!](https://qrcdr.pro/)

---

### ✨ Key Features (Free Version)

* **Frontend User Generator:** A clean, interactive interface available to all your website visitors.
* **Intuitive Gutenberg Block:** Easily insert the generator into any page or post. Configure active services, default styles, and colors directly from the editor sidebar.
* **Advanced Design Customization:**
  * **Colors & Gradients:** Choose solid colors or professional linear/radial gradients.
  * **Custom Patterns:** Select from various body shapes, including dots and different geometric patterns.
  * **Custom Eyes:** Personalize the corner "eye" styles (both frame and eyeball) for a unique look.
  * **Designer Frames:** Add frames with customizable "Scan Me" text labels to increase engagement.
  * **Logo Upload:** Allow users to center their own brand logo within the QR code.
* **14+ Supported Data Types:**
  * Websites (URL), Plain Text, Email Addresses.
  * Location (OpenStreetMap), Phone Numbers, SMS, WhatsApp, Skype.
  * Zoom Meetings, Wi-Fi Network Credentials.
  * vCard (Digital Business Card), Events (iCalendar).
  * PayPal Checkout and Bitcoin addresses.
* **High-Resolution Downloads:** Immediate export in **PNG, SVG, and PDF** formats, ready for digital use or professional printing.

### 🔒 Privacy & Performance: The Self-Hosted Advantage

Unlike many QR generators that rely on external cloud APIs, **QRcdr runs entirely on your own server**. This provides a professional, high-performance foundation for your site:

* **100% Private & GDPR Ready:** Since all generation happens locally, sensitive user data (such as Wi-Fi passwords or contact details) never leaves your server.
* **Optimal Speed:** Benefit from instant QR code generation. By processing requests on-site, you eliminate the latency of third-party API calls, ensuring a snappier experience for your visitors.
* **Total Autonomy:** The generation engine is fully integrated into the plugin. Your tool remains available and under your direct control at all times, independent of external service status.
* **Data Sovereignty:** No third-party tracking pixels or external scripts are involved in the process. You maintain full ownership of your site’s data and your users' privacy.

---

### 🚀 Scale Your Business with QRcdr PRO

The PRO version transforms the generator into a data-driven marketing platform:

* **Dynamic QR Codes:** Change the destination URL or content at any time, even after the code has been printed.
* **Advanced Analytics:** Track performance with detailed statistics on scans, geographic location, and device types.
* **Professional Templates:** Access exclusive business types such as Digital Menus, Coupons, Feedback forms, and vCard Plus.
* **SaaS & Monetization:** Build your own business by offering paid plans. Manage subscriptions, recurring payments, and generation limits directly from your WordPress dashboard.
* **User Dashboard:** A private area where registered users can save, edit, and monitor their dynamic QR codes over time.

Learn more at **[qrcdr.pro](https://qrcdr.pro/)**

---

== External Services ==

This plugin uses OpenStreetMap services to display maps and locate coordinates.

**OpenStreetMap (Map Tiles)**

* **Service:** Provides the graphical map tiles used in the "Location" tab.
* **Used for:** Displaying the map so users can pick a location.
* **Data sent:** When the map loads, the user's browser makes requests to OpenStreetMap servers. This transmits standard request data (IP address, User Agent) to retrieve the map images.
* [Privacy Policy](https://wiki.openstreetmap.org/wiki/Privacy_Policy) - [Terms](https://www.openstreetmap.org/copyright)

**Nominatim (Address Search)**

* **Service:** OpenStreetMap's geocoding service.
* **Used for:** Converting the text address entered by the user into geographic coordinates (Latitude/Longitude).
* **Data sent:** The address string typed by the user is sent to Nominatim servers via an API request.
* [Privacy Policy](https://osmfoundation.org/wiki/Privacy_Policy) - [Usage Policy](https://operations.osmfoundation.org/policies/nominatim/)

---

== Copyright ==

* Default maps data provided by: **OpenStreetMap** under [ODbL](https://www.openstreetmap.org/copyright).

---

#### More from Nicola Franchini

If you find QRcdr useful, you might also like my other tools for WordPress:

* 🖼️ **[VenoBox](https://veno.es/venobox/):** A fast, responsive, and flexible lightbox for images, videos, and galleries. Zero jQuery dependency.
* 📍 **[VenoMaps](https://veno.es/venomaps/):** The ultimate **Google Maps alternative**. Create fast, privacy-friendly maps using **OpenStreetMap**. No API keys required, no hidden costs, and zero configuration headaches.

**Discover all my solutions at [veno.es](https://veno.es/shop/).**
High-quality scripts, premium add-ons, and professional tools designed for performance-focused developers.

== Installation ==

1. Upload the `qrcdr` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Insert the **'QRcdr'** block into any page or post using the Gutenberg editor.
4. Use the block settings sidebar to configure the appearance and active features for the frontend user.

== Screenshots ==

1. The clean and modern generator interface on the frontend.
2. Advanced customization example with gradients, logos, and custom eyes.
3. The QRcdr block within the Gutenberg editor showing configuration options.
4. General settings panel in the WordPress backend.

== Frequently Asked Questions ==

**Why should I add a QR code generator to my site?**
Providing a free, useful tool like a **QRcdr** increases your site's value, encourages repeat visits, and boosts user engagement. It is ideal for marketing agencies, service providers, or tech blogs.

**What is a static QR Code?**
A static QR code encodes information directly into the graphic pattern. Once generated, the content cannot be changed. These codes are permanent, reliable, and perfect for information that does not require future updates.

**Can I create dynamic or trackable QR Codes?**
Yes, but this requires **QRcdr PRO**. The PRO version allows you to edit destination links in real-time and track scan statistics, turning every code into a measurable marketing asset.

**Is the generator user-friendly for my visitors?**
Absolutely. The QRcdr interface is clean, responsive, and guides users step-by-step through the customization and download process in seconds.

**Do visitors need an account to download a QR code?**
No. In the free version, the generator is accessible to anyone visiting the page where you placed the block. No login or registration is required.

**What download formats are supported?**
Users can download codes in **PNG** (web), **SVG** (vector format for designers), and **PDF** (best for printing), ensuring maximum clarity at any size. Note: The PDF format does not support gradient colors.

**How can I use the generator in the Classic Editor or a Page Builder (like Elementor)?**
While optimized for Gutenberg, you can use the generator anywhere via shortcode. To get the exact configuration you want:
1. Create a draft page using the Block Editor (Gutenberg).
2. Insert the QRcdr block and configure the styles/settings.
3. Click the three dots (options) on the block and select "Edit as HTML".
4. Copy the generated shortcode (e.g., `[qrcdr color="#000000" ... ]`) and paste it into the Classic Editor, Elementor, or a widget.

**Can I limit the available services?**
Yes. Within the Gutenberg block settings, you can individually toggle which QR code types (services) are visible to the end-user on the frontend.

== Changelog ==

= 1.2.8 =
* Fix: Missing character escaping (;, :, \, ") in Wi-Fi SSID and password fields.
* Fix: Calendar event corruption caused by absint() destroying ISO dates, and added missing RFC 5545 UID and DTSTAMP fields.
* Fix: vCard ADR positional field misalignment and missing RFC 2426 text escaping.
* Fix: Phone number formatting errors (duplicate "++" prefixes, unstripped whitespace, and invalid "+" in wa.me URLs).
* Fix: Coordinate parsing failure on zero values and unhandled decimal commas in Location.
* Fix: Zoom meeting ID sanitization, mandatory password limitation, and missing URL encoding on Zoom passcodes.
* Fix: URL-encoding breaking "live:" Skype accounts, and unvalidated Skype action parameters.
* Fix: Data corruption caused by sanitize_text_field() stripping characters in passwords and raw text.
* Update: Centralized all input sanitization, wp_unslash handling, and validation logic into the QRcdrFn helper class.
* Update: Standardized query string generation across all handlers to RFC 3986 (%20 instead of +).
* Update: Enforced the 2,953-byte payload limit (ISO/IEC 18004) to prevent QR code generation crashes.

= 1.2.7 =
* Fix: Format svg path in UI, tested on WP 7.2 RC2
* New: window.QRCdr_API.setContent() to set QR content without triggering syncSectionJSON overwrite
* New: updateQr() accepts skipContentSync option to prevent content overwrite on non-content tabs
* Fix: Case 'text' no longer applies sanitize_textarea_field; content is preserved exactly as written
* Fix: Two points at start of text content (e.g. "Content: ...") are replaced with fullwidth colon to prevent scanner URI misinterpretation
* New: raw_text flag in case 'text' skips the colon fix, allowing intentional URI schemes (mailto:, tel:, skype:, etc.) via API

= 1.2.6 =
* New: Shared logo resolver used by preview, save, download and REST generation
* New: Centralized style sanitization applied to every QR generation (frames, patterns, colors, fonts, labels, ranges, level, background)
* New: Offloaded media support (S3/CDN): logos are fetched from the attachment URL when the local file is missing
* New: qrcdr_logo_allowed_hosts filter to restrict remote logo downloads to specific hosts
* New: qrcdr_sanitized_style filter to customize the sanitized style payload
* Update: Logo sources (attachment ID, uploads URL, remote URL, data URI) are normalized and validated before rendering
* Update: Logo files limited to 2 MB and 4096x4096 px, with PNG, JPEG, GIF, WebP and SVG whitelist
* Update: Remote logo downloads use wp_safe_remote_get with private IP/localhost blocking, redirect and size limits
* Update: Remote SVG logos are rejected and local SVG logos are checked for active content
* Update: Frame labels are limited to 120 characters and escaped in the SVG output
* Fix: transparent set to false no longer enables a transparent background
* Fix: Invalid frame or error correction level values no longer emit PHP warnings
* Fix: Logo resolution no longer depends on mime_content_type

= 1.2.5 =
* Fix: Apply front color to grouped patterns
* Fix: Save existing dynamic QR codes, bug raised with qrcdr version 1.2.3

= 1.2.3 =
* Update: QR code international standard ISO/IEC 18004 quiet zone forced to 4 modules
* Update: More robust PNG export with error handling and blob URL cleanup across browsers
* Update: SVG-to-PNG export loads the SVG via fetch + blob URL to avoid CORS/referrer/cache issues
* Update: SVG/PNG dimensions now forced to matrix_point_size * 25 (200 / 400 / 600 / 800 px inclusive frame)
* Update: Removed 2x upscale on PNG canvas so PNG matches SVG dimensions exactly
* Update: improved performances for svg creation

= 1.2.2 =
* Fix: Preserve query string ampersands in ajax_process

= 1.2.1 =
* Update: New bootstrap helper css classes

= 1.2.0 =
* Fix: Event Tab int() start time and end time
* Update: admin templates icon

= 1.1.9 =
* Update: tested up to WordPress 7.1

= 1.1.8 =
* Fix: mPDF library now works on PHP 7.4
* Fix: PDF download no longer requires re-saving the permalinks
* Update: PDF download button hidden when mPDF is not available

= 1.1.7 =
* Fix: Include Mpdf Library

= 1.1.6 =
* Update: UI improvements

= 1.1.5 =
* Fix: Activate negative qr only if background image is selected
* Update: Accessibility (WCAG) standards
* Update: Minor improvements

= 1.1.4 =
* New: window.QRCdr_API.defaults to handle debounce and timings
* Update: Tested up to WordPress 7.0

= 1.1.3 =
* Update: New promo for QRcdr PRO
* Update: Minor improvements

= 1.1.2 =
* Fix: wp_localze_data globally for main 'QRCDR'

= 1.1.1 =
* New: Utilities qrcdr_blueprint(),  qrcdr_fonts(),  qrcdr_icons(),  qrcdr_patterns(),  qrcdr_renderer()
* Update: Drag n drop for block settings improved
* Update: custom units for range component
* Update: Inputs Blueprint
* Update: Performances improvements.
* Update: UI/UX improvements
* Update: Remove error correction level filter
* Fix: skip double initialization for cropper

= 1.1.0 =
* New: QRcdr PRO custom email template
* Update: QRcdr PRO Launch

= 1.0.9 =
* New: Liquid glass scroll buttons
* Update: New UI for colorpickers
* Update: UI improvements
* Update: Code optimization

= 1.0.8 =
* Update: First Service tab active
* Update: Option default tab removed
* Update: Admin defaults preview
* Update: Features accordion options improved
* Fix: Schedule event to remove expired static QR codes
* Fix: Set default border radius on new blocks

= 1.0.7 =
* Fix: Show frame fonts
* Update: Discrete plugin review notice

= 1.0.6 =
* Update: Block option draggable items improved
* Update: translations update

= 1.0.5 =
* Update: update scroll navigation icons

= 1.0.4 =
* Update: replace Spectrum Vanilla with Coloris
* Fix: options feature icon
* Update remove background feature

= 1.0.3 =
* Update: replace tempusdominus with flatpickr
* Update: export qrcdr_plugin()->utils
* Fix: update block features when new ones are added to the plugin
* Fix: keep openlayers css

= 1.0.2 =
* Update: Draggable and sortable Services from block settings
* Update: Border radius preview with range slider in general settings
* Update: qrcdrlib

= 1.0.1 =

* Update: Tested up to: 6.9
* Update: WP Blocks v3
* Update: block UI improvements

= 1.0.0 =
* Initial release of the plugin.
* Provides a frontend static QR code generator for site visitors.
* Seamless integration via a dedicated Gutenberg block.
* Full visual customization: colors, gradients, logos, frames, and patterns.
* Support for multiple data types (URL, Text, E-mail, Wi-Fi, etc.).
* Fallback support with a flexible shortcode `[qrcdr]`.
