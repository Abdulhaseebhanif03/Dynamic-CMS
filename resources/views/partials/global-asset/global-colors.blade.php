{{-- GLOBAL COLORS (CMS driven) --}}
<style>
html:root {
  /* Base Colors */
  --white-color: {{ $colors['base']['white'] ?? '#ffffff' }};
  --black-color: {{ $colors['base']['black'] ?? '#000000' }};
  --heading-color: {{ $colors['base']['heading'] ?? '#00001b' }};
  --body-color: {{ $colors['base']['body'] ?? '#555555' }};
  --accent-color: {{ $colors['base']['accent'] ?? '#890c25' }};
  --accent-color-dark: {{ $colors['base']['accent_dark'] ?? '#5c0a1a' }};
  --light-bg: {{ $colors['base']['light_bg'] ?? '#f5f7fa' }};
  --light-bg-alt: {{ $colors['base']['light_bg_alt'] ?? '#c3cfe2' }};
  --secondary-bg: {{ $colors['base']['secondary_bg'] ?? '#ffecd2' }};
  --secondary-bg-alt: {{ $colors['base']['secondary_bg_alt'] ?? '#fcb69f' }};
  --gray-color: {{ $colors['base']['gray'] ?? '#f4f3ef' }};
  --gray-light-color: {{ $colors['base']['gray_light'] ?? '#f8f9fa' }};
  --gray-bg-color: {{ $colors['base']['gray_bg'] ?? '#f8f9fc' }};
  --gray-hover-color: {{ $colors['base']['gray_hover'] ?? '#e0e0e0' }};
  --gray-row-hover: {{ $colors['base']['gray_row_hover'] ?? '#fafafa' }};
  --gray-table-header: {{ $colors['base']['gray_table_header'] ?? '#f9f9f9' }};
  --border-color: {{ $colors['base']['border'] ?? '#d9d9d9' }};
  --border-light-color: {{ $colors['base']['border_light'] ?? '#dfdfdf' }};
  --border-medium-color: {{ $colors['base']['border_medium'] ?? '#d0d0d0' }};
  --border-soft-color: {{ $colors['base']['border_soft'] ?? '#e5e5e5' }};
  --border-section-color: {{ $colors['base']['border_section'] ?? '#e8eaef' }};
  --border-card-color: {{ $colors['base']['border_card'] ?? '#e0e4ea' }};
  --border-row-color: {{ $colors['base']['border_row'] ?? '#f0f0f0' }};
  --border-row-light: {{ $colors['base']['border_row_light'] ?? '#eee' }};

  /* Component Colors */
  --card-bg: {{ $colors['components']['card_bg'] ?? '#ffffff' }};
  --card-border: {{ $colors['components']['card_border'] ?? '#dfdfdf' }};
  --section-bg-light: {{ $colors['components']['section_bg_light'] ?? '#f8f9fa' }};
  --overlay-dark: {{ $colors['components']['overlay_dark'] ?? 'rgba(0,0,0,0.5)' }};
  --overlay-light: {{ $colors['components']['overlay_light'] ?? 'rgba(255,255,255,0.1)' }};
  --overlay-white-soft: {{ $colors['components']['overlay_white_soft'] ?? 'rgba(255,255,255,0.2)' }};
  --shadow-light: {{ $colors['components']['shadow_light'] ?? 'rgba(0,0,0,0.04)' }};
  --shadow-medium: {{ $colors['components']['shadow_medium'] ?? 'rgba(0,0,0,0.1)' }};
  --shadow-heavy: {{ $colors['components']['shadow_heavy'] ?? 'rgba(0,0,0,0.15)' }};
  --hover-shadow: {{ $colors['components']['hover_shadow'] ?? '0 5px 15px rgba(0,0,0,0.08)' }};
  --hover-shadow-lg: {{ $colors['components']['hover_shadow_lg'] ?? '0 10px 30px rgba(0,0,0,0.1)' }};
  --shadow-card: {{ $colors['components']['shadow_card'] ?? '0 4px 24px rgba(0,0,0,0.06)' }};
  --shadow-card-lg: {{ $colors['components']['shadow_card_lg'] ?? '0 6px 28px rgba(0,0,0,0.08)' }};
  --section-bg-gradient: {{ $colors['components']['section_bg_gradient'] ?? 'linear-gradient(180deg, #fafbfc 0%, #f5f6f8 100%)' }};
  --section-bg-gradient-alt: {{ $colors['components']['section_bg_gradient_alt'] ?? 'linear-gradient(180deg, #f8f9fb 0%, #f1f3f6 100%)' }};
  --sidebar-inactive-bg: {{ $colors['components']['sidebar_inactive_bg'] ?? '#f5f5f5' }};

  /* Text Opacity */
  --text-opacity-5: {{ $colors['text']['opacity_5'] ?? '0.5' }};
  --text-opacity-6: {{ $colors['text']['opacity_6'] ?? '0.6' }};
  --text-opacity-7: {{ $colors['text']['opacity_7'] ?? '0.7' }};
  --text-opacity-75: {{ $colors['text']['opacity_75'] ?? '0.75' }};
  --text-opacity-8: {{ $colors['text']['opacity_8'] ?? '0.8' }};
  --text-opacity-85: {{ $colors['text']['opacity_85'] ?? '0.85' }};
  --text-opacity-9: {{ $colors['text']['opacity_9'] ?? '0.9' }};
  --text-opacity-95: {{ $colors['text']['opacity_95'] ?? '0.95' }};

  /* Spacing */
  --section-py: {{ $colors['spacing']['section_py'] ?? '100px' }};
  --section-py-lg: {{ $colors['spacing']['section_py_lg'] ?? '70px' }};
  --card-padding: {{ $colors['spacing']['card_padding'] ?? '30px' }};
  --card-padding-sm: {{ $colors['spacing']['card_padding_sm'] ?? '25px' }};
  --gap-sm: {{ $colors['spacing']['gap_sm'] ?? '12px' }};
  --gap-md: {{ $colors['spacing']['gap_md'] ?? '15px' }};
  --gap-lg: {{ $colors['spacing']['gap_lg'] ?? '30px' }};

  /* Border Radius */
  --radius-sm: {{ $colors['border_radius']['sm'] ?? '4px' }};
  --radius-md: {{ $colors['border_radius']['md'] ?? '8px' }};
  --radius-lg: {{ $colors['border_radius']['lg'] ?? '10px' }};
  --radius-xl: {{ $colors['border_radius']['xl'] ?? '12px' }};
  --radius-2xl: {{ $colors['border_radius']['2xl'] ?? '16px' }};
  --radius-full: {{ $colors['border_radius']['full'] ?? '50%' }};

  /* Transitions */
  --transition-default: {{ $colors['transitions']['default'] ?? 'all 0.3s ease' }};
  --transition-fast: {{ $colors['transitions']['fast'] ?? 'all 0.2s ease' }};
  --transition-slow: {{ $colors['transitions']['slow'] ?? 'all 0.4s ease' }};

  /* Hover Effects */
  --hover-translate-y: {{ $colors['hover']['translate_y'] ?? 'translateY(-3px)' }};
  --hover-translate-y-lg: {{ $colors['hover']['translate_y_lg'] ?? 'translateY(-5px)' }};
  --hover-scale: {{ $colors['hover']['scale'] ?? 'scale(1.05)' }};
  --hover-scale-sm: {{ $colors['hover']['scale_sm'] ?? 'scale(1.1)' }};

  /* Gradient Colors */
  --gradient-primary-start: {{ $colors['gradient']['primary_start'] ?? '#667eea' }};
  --gradient-primary-end: {{ $colors['gradient']['primary_end'] ?? '#764ba2' }};
  --gradient-secondary-start: {{ $colors['gradient']['secondary_start'] ?? '#f093fb' }};
  --gradient-secondary-end: {{ $colors['gradient']['secondary_end'] ?? '#f5576c' }};
  --gradient-direction: {{ $colors['gradient']['direction'] ?? '135deg' }};
  --gradient-primary: linear-gradient({{ $colors['gradient']['direction'] ?? '135deg' }}, {{ $colors['gradient']['primary_start'] ?? '#667eea' }} 0%, {{ $colors['gradient']['primary_end'] ?? '#764ba2' }} 100%);
  --gradient-secondary: linear-gradient({{ $colors['gradient']['direction'] ?? '135deg' }}, {{ $colors['gradient']['secondary_start'] ?? '#f093fb' }} 0%, {{ $colors['gradient']['secondary_end'] ?? '#f5576c' }} 100%);

  /* Header & Footer Theme Colors */
  --header-bg-color: {{ $colors['base']['header_bg'] ?? '#ffffff' }};
  --header-text-color: {{ $colors['base']['header_text'] ?? '#000000' }};
  --footer-bg-color: {{ $colors['base']['footer_bg'] ?? '#1a1a2e' }};
  --footer-text-color: {{ $colors['base']['footer_text'] ?? '#ffffff' }};

  /* Button Styles */
  --btn-text-color: {{ $colors['buttons']['text_color'] ?? '#ffffff' }};
  --btn-padding-y: {{ $colors['buttons']['padding_y'] ?? '14px' }};
  --btn-padding-x: {{ $colors['buttons']['padding_x'] ?? '28px' }};
  --btn-border-radius: {{ $colors['buttons']['border_radius'] ?? '10px' }};
  --btn-font-size: {{ $colors['buttons']['font_size'] ?? '16px' }};
  --btn-font-weight: {{ $colors['buttons']['font_weight'] ?? '500' }};

  /* Theme Primary Colors */
  --theme-primary-color: {{ $themeAssets['colors']['primary'] ?? '#007bff' }};
  --theme-secondary-color: {{ $themeAssets['colors']['secondary'] ?? '#6c757d' }};
  --theme-accent-color: {{ $themeAssets['colors']['accent'] ?? '#17a2b8' }};
}

@foreach(($colors['themes'] ?? []) as $themeClass => $theme)
html.{{ $themeClass }} {
  @isset($theme['accent'])
    --accent-color: {{ $theme['accent'] }};
  @endisset
}
@endforeach

/* Header Styling from Theme */
.td_site_header,
.td_site_header.td_style_1,
.td_site_header .td_main_header {
  background-color: var(--header-bg-color) !important;
}

.td_site_header .td_nav_list > li > a,
.td_site_header .td_main_header_left a,
.td_site_header .td_main_header_right a,
.td_site_header .td_hamburger_btn {
  color: var(--header-text-color) !important;
}

/* Footer Styling from Theme - Background */
/* Override theme-specific footer backgrounds */
body .td_footer,
body .td_footer.td_style_1,
body .td_footer.td_style_2,
body .td_footer.td_style_3,
body .td_footer.td_color_1,
body .td_footer.td_color_2,
body .td_footer.td_color_3,
body .td_footer.td_type_1,
body .td_footer.td_type_2,
body .td_footer.td_hobble,
body footer.td_footer,
.theme-modern .td_footer,
.theme-default .td_footer,
[class*="theme-"] .td_footer,
body[class*="theme-"] .td_footer,
body[class*="theme-"] footer.td_footer {
  background: var(--footer-bg-color) !important;
  background-color: var(--footer-bg-color) !important;
}

body .td_footer .td_footer_bottom,
body .td_footer.td_style_1 .td_footer_bottom,
body footer.td_footer .td_footer_bottom,
[class*="theme-"] .td_footer .td_footer_bottom {
  background: var(--footer-bg-color) !important;
  background-color: var(--footer-bg-color) !important;
  border-top-color: rgba(255,255,255,0.1) !important;
}

/* Footer Styling from Theme - Text Colors */
body .td_footer,
body .td_footer *,
body .td_footer p,
body .td_footer a,
body .td_footer span,
body .td_footer li,
body .td_footer ul,
body .td_footer div,
body .td_footer h1,
body .td_footer h2,
body .td_footer h3,
body .td_footer h4,
body .td_footer h5,
body .td_footer h6,
body .td_footer .td_footer_widget,
body .td_footer .td_footer_widget_title,
body .td_footer .td_footer_text_widget,
body .td_footer .td_footer_text_widget p,
body .td_footer .td_footer_widget_menu,
body .td_footer .td_footer_widget_menu li,
body .td_footer .td_footer_widget_menu li a,
body .td_footer .td_footer_address_widget,
body .td_footer .td_footer_address_widget li,
body .td_footer .td_footer_address_widget li a,
body .td_footer .td_footer_address_widget li i,
body .td_footer .td_copyright,
body .td_footer .td_footer_bottom,
body .td_footer .td_footer_bottom p,
body .td_footer .td_footer_bottom a,
body .td_footer .td_footer_bottom_in,
body .td_footer .td_footer_bottom_in p,
body .td_footer .td_footer_bottom_in a,
body .td_footer .td_footer_social_btns,
body .td_footer .td_footer_social_btns a,
body .td_footer .td_footer_social_btns a i,
body .td_footer .td_white_color,
body .td_footer .td_medium,
body .td_footer .td_fs_18,
body .td_footer .td_fs_32,
body .td_footer .td_mb_20,
body .td_footer .td_mb_30,
body .td_footer .td_opacity_7,
body .td_footer .td_newsletter,
body .td_footer .td_newsletter p,
body .td_footer .td_footer_row,
body .td_footer .td_footer_col,
[class*="theme-"] .td_footer,
[class*="theme-"] .td_footer *,
[class*="theme-"] .td_footer p,
[class*="theme-"] .td_footer a,
[class*="theme-"] .td_footer h2,
[class*="theme-"] .td_footer .td_footer_widget_title,
[class*="theme-"] .td_footer .td_footer_widget_menu li a {
  color: var(--footer-text-color) !important;
}

/* Footer Links Hover */
body .td_footer a:hover,
body .td_footer .td_footer_widget_menu li a:hover,
body .td_footer .td_footer_address_widget li a:hover,
body .td_footer .td_footer_bottom a:hover,
[class*="theme-"] .td_footer a:hover {
  color: var(--theme-accent-color) !important;
}

/* Global Button Styles */
.td_btn,
.td_btn.td_style_1,
.td_btn.td_style_2,
a.td_btn,
button.td_btn,
.td_btn_in {
  background: var(--gradient-primary) !important;
  color: var(--btn-text-color) !important;
  padding: var(--btn-padding-y) var(--btn-padding-x) !important;
  border-radius: var(--btn-border-radius) !important;
  font-size: var(--btn-font-size) !important;
  font-weight: var(--btn-font-weight) !important;
  border: none !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
}

.td_btn:hover,
.td_btn.td_style_1:hover,
a.td_btn:hover,
button.td_btn:hover {
  background: linear-gradient(var(--gradient-direction), var(--gradient-primary-end) 0%, var(--gradient-primary-start) 100%) !important;
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
  color: var(--btn-text-color) !important;
}

.td_btn .td_btn_in,
.td_btn.td_style_1 .td_btn_in {
  background: transparent !important;
  padding: 0 !important;
  color: inherit !important;
}

/* Remove ::before pseudo-element overlay from buttons */
.td_btn .td_btn_in::before,
.td_btn.td_style_1 .td_btn_in::before,
.td_btn.td_style_1.td_type_3 .td_btn_in::before,
.td_btn.td_style_1.td_type_4 .td_btn_in::before,
.td_btn.td_style_1.td_type_3:hover .td_btn_in::before,
.td_btn.td_style_1.td_type_4:hover .td_btn_in::before {
  display: none !important;
  content: none !important;
  background: none !important;
  opacity: 0 !important;
}

/* Fix type_3 outline buttons (like Read More) */
.td_btn.td_style_1.td_type_3 {
  background: var(--gradient-primary) !important;
  border: none !important;
}

.td_btn.td_style_1.td_type_3 .td_btn_in {
  border: none !important;
  color: var(--btn-text-color) !important;
}

.td_btn.td_style_1.td_type_3 .td_btn_in.td_accent_color,
.td_btn.td_style_1.td_type_3 .td_btn_in span {
  color: var(--btn-text-color) !important;
}

.td_btn.td_style_1.td_type_3:hover {
  background: linear-gradient(var(--gradient-direction), var(--gradient-primary-end) 0%, var(--gradient-primary-start) 100%) !important;
}

.td_btn.td_style_1.td_type_3:hover .td_btn_in,
.td_btn.td_style_1.td_type_3:hover .td_btn_in.td_accent_color,
.td_btn.td_style_1.td_type_3:hover .td_btn_in span {
  color: var(--btn-text-color) !important;
  border: none !important;
}

/* Fix type_4 expand buttons - disable hover expand, show text always */
.td_btn.td_style_1.td_type_4 {
  background: var(--gradient-primary) !important;
  border: none !important;
}

.td_btn.td_style_1.td_type_4 .td_btn_in {
  border: none !important;
  color: var(--btn-text-color) !important;
  padding: var(--btn-padding-y) var(--btn-padding-x) !important;
  gap: 10px !important;
}

.td_btn.td_style_1.td_type_4 .td_btn_in.td_accent_color,
.td_btn.td_style_1.td_type_4 .td_btn_in span,
.td_btn.td_style_1.td_type_4 .td_btn_text,
.td_btn.td_style_1.td_type_4 .td_btn_icon {
  color: var(--btn-text-color) !important;
}

/* Hide the + icon completely */
.td_btn.td_style_1.td_type_4 .td_btn_icon {
  display: none !important;
}

/* Show text always (not just on hover) */
.td_btn.td_style_1.td_type_4 .td_btn_text {
  max-width: none !important;
  overflow: visible !important;
}

.td_btn.td_style_1.td_type_4 .td_btn_icon svg,
.td_btn.td_style_1.td_type_4 .td_btn_icon svg path {
  fill: var(--btn-text-color) !important;
  stroke: var(--btn-text-color) !important;
}

/* Disable hover expand - keep same style */
.td_btn.td_style_1.td_type_4:hover {
  background: var(--gradient-primary) !important;
  transform: none !important;
  box-shadow: none !important;
}

.td_btn.td_style_1.td_type_4:hover .td_btn_in {
  color: var(--btn-text-color) !important;
  border: none !important;
  padding: var(--btn-padding-y) var(--btn-padding-x) !important;
  gap: 10px !important;
}

.td_btn.td_style_1.td_type_4:hover .td_btn_in.td_accent_color,
.td_btn.td_style_1.td_type_4:hover .td_btn_in span,
.td_btn.td_style_1.td_type_4:hover .td_btn_text,
.td_btn.td_style_1.td_type_4:hover .td_btn_icon {
  color: var(--btn-text-color) !important;
}

.td_btn svg,
.td_btn i {
  color: var(--btn-text-color) !important;
  fill: var(--btn-text-color) !important;
}

.td_btn svg path {
  fill: var(--btn-text-color) !important;
}

/* Outline Button Variant */
.td_btn.td_btn_outline,
.td_btn_outline {
  background: transparent !important;
  border: 2px solid var(--gradient-primary-start) !important;
  color: var(--gradient-primary-start) !important;
}

.td_btn.td_btn_outline:hover,
.td_btn_outline:hover {
  background: var(--gradient-primary) !important;
  color: var(--btn-text-color) !important;
  border-color: transparent !important;
}

/* ============================================
   SIDE HEADER (Mobile Menu Panel)
   ============================================ */

/* Side Header Overlay */
.td_side_header_overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
  z-index: 9998;
}

html.td_hamburger_active .td_side_header_overlay {
  opacity: 1;
  visibility: visible;
}

/* Side Header Panel */
.td_side_header {
  position: fixed;
  top: 0;
  right: -400px;
  width: 380px;
  max-width: 90vw;
  height: 100vh;
  background: #fff;
  z-index: 9999;
  transition: right 0.3s ease;
  overflow-y: auto;
  overflow-x: hidden;
  box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
}

.td_side_header.active {
  right: 0;
}

/* Side Header Inner Content */
.td_side_header_in {
  padding: 30px 25px;
  padding-bottom: 50px;
}

/* Close Button */
.td_side_header .td_close {
  position: absolute;
  top: 20px;
  right: 20px;
  width: 30px;
  height: 30px;
  cursor: pointer;
  background: transparent;
  border: none;
  z-index: 10;
}

.td_side_header .td_close::before,
.td_side_header .td_close::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 20px;
  height: 2px;
  background: #333;
  transition: all 0.3s ease;
}

.td_side_header .td_close::before {
  transform: translate(-50%, -50%) rotate(45deg);
}

.td_side_header .td_close::after {
  transform: translate(-50%, -50%) rotate(-45deg);
}

.td_side_header .td_close:hover::before,
.td_side_header .td_close:hover::after {
  background: var(--accent-color, #890c25);
}

/* Side Header Logo */
.td_side_header .td_site_branding {
  display: block;
  margin-bottom: 30px;
}

.td_side_header .td_site_branding img {
  max-height: 45px;
  width: auto;
}

/* Side Navigation Menu */
.td_side_nav {
  margin-bottom: 30px;
}

.td_side_nav_list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.td_side_nav_list > li {
  border-bottom: 1px solid #eee;
}

.td_side_nav_list > li > a {
  display: block;
  padding: 12px 0;
  color: #333;
  font-size: 15px;
  font-weight: 500;
  text-decoration: none;
  transition: color 0.3s ease;
}

.td_side_nav_list > li > a:hover {
  color: var(--accent-color, #890c25);
}

/* Dropdown Toggle in Side Nav */
.td_side_nav_list .td_munu_dropdown_toggle {
  position: absolute;
  right: 0;
  top: 10px;
  width: 30px;
  height: 30px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

.td_side_nav_list .td_munu_dropdown_toggle span {
  display: block;
  width: 10px;
  height: 2px;
  background: #333;
  position: relative;
  transition: all 0.3s ease;
}

.td_side_nav_list .td_munu_dropdown_toggle span::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 2px;
  height: 10px;
  background: #333;
  transform: translate(-50%, -50%);
  transition: all 0.3s ease;
}

.td_side_nav_list li.active > .td_munu_dropdown_toggle span::after {
  opacity: 0;
}

/* Side Nav - Menu Item with Children */
.td_side_nav_list .menu-item-has-children {
  position: relative;
}

.td_side_nav_list .menu-item-has-children > a {
  padding-right: 40px;
}

/* Submenu in Side Nav */
.td_side_nav_list ul {
  display: none;
  list-style: none;
  padding: 0 0 0 15px;
  margin: 0;
  background: #f9f9f9;
}

.td_side_nav_list ul li a {
  display: block;
  padding: 10px 15px;
  color: #555;
  font-size: 14px;
  text-decoration: none;
  border-bottom: 1px solid #eee;
  transition: all 0.3s ease;
}

.td_side_nav_list ul li:last-child a {
  border-bottom: none;
}

.td_side_nav_list ul li a:hover {
  color: var(--accent-color, #890c25);
  padding-left: 20px;
}

/* Side Header Box Sections */
.td_side_header_box {
  margin-bottom: 25px;
  padding-top: 20px;
  border-top: 1px solid #eee;
}

.td_side_header_box:first-of-type {
  border-top: none;
  padding-top: 0;
}

.td_side_header_heading {
  font-size: 22px;
  font-weight: 600;
  color: #333;
  line-height: 1.4;
  margin-bottom: 20px;
}

.td_side_header_title {
  font-size: 16px;
  font-weight: 600;
  color: #333;
  margin-bottom: 15px;
}

/* Contact Info in Side Header */
.td_side_header_contact_info {
  list-style: none;
  padding: 0;
  margin: 0;
}

.td_side_header_contact_info li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 12px;
  font-size: 14px;
  color: #555;
}

.td_side_header_contact_info li i {
  color: var(--accent-color, #890c25);
  font-size: 16px;
  margin-top: 2px;
  flex-shrink: 0;
}

.td_side_header_contact_info li a {
  color: #555;
  text-decoration: none;
  transition: color 0.3s ease;
}

.td_side_header_contact_info li a:hover {
  color: var(--accent-color, #890c25);
}

/* Newsletter Form in Side Header */
.td_newsletter_form {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.td_newsletter_input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 14px;
  outline: none;
  transition: border-color 0.3s ease;
}

.td_newsletter_input:focus {
  border-color: var(--accent-color, #890c25);
}

.td_newsletter_form .td_btn {
  width: 100%;
}

/* Social Buttons in Side Header */
.td_side_header_box .td_social_btns {
  display: flex;
  gap: 10px;
}

.td_side_header_box .td_social_btns a {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f5f5;
  border-radius: 50%;
  color: #333;
  font-size: 16px;
  transition: all 0.3s ease;
}

.td_side_header_box .td_social_btns a:hover {
  background: var(--accent-color, #890c25);
  color: #fff;
}

</style>
