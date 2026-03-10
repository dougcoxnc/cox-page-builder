<?php
/**
 * Plugin Name: Cox Page Builder
 * Plugin URI:  https://example.com/
 * Description: Adds an admin page that generates a Claude Code prompt for building WordPress pages.
 * Version:     1.0.0
 * Author:      ideaBoss
 * Author URI:  https://example.com/
 * License:     GPLv2 or later
 * Text Domain: cox-page-builder
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the admin menu item.
 */
function cpb_cox_builder_menu() {
    add_menu_page(
        'Cox Page Builder',         // Page title
        'Cox Page Builder',         // Menu label
        'edit_pages',               // Capability (editors and above)
        'cox-page-builder',         // Menu slug
        'cpb_cox_builder_page',     // Callback
        'dashicons-layout',         // Icon
        30                          // Position (after Comments)
    );
}
add_action( 'admin_menu', 'cpb_cox_builder_menu' );

/**
 * Enqueue required scripts (the WP media library) for the admin page.
 */
function cpb_cox_builder_enqueue( $hook ) {
    if ( $hook !== 'toplevel_page_cox-page-builder' ) {
        return;
    }
    wp_enqueue_media(); // Loads WP Media Library
}
add_action( 'admin_enqueue_scripts', 'cpb_cox_builder_enqueue' );

/**
 * Helper: Section wrapper markup.
 */
function cpb_section( $title, $desc = '', $id = '' ) {
    $id_attr = $id ? ' id="' . esc_attr( $id ) . '"' : '';
    echo '<div class="cpb-section"' . $id_attr . '>';
    echo '<h2 class="cpb-section-title">' . esc_html( $title ) . '</h2>';
    if ( $desc ) {
        echo '<p class="cpb-section-desc">' . esc_html( $desc ) . '</p>';
    }
    echo '<table class="form-table" role="presentation">';
}

function cpb_section_end() {
    echo '</table></div>';
}

/**
 * Helper: Row markup for the settings table.
 */
function cpb_row( $label, $field_html, $desc = '', $required = false ) {
    $req = $required ? ' <span class="cpb-required">*</span>' : '';
    echo '<tr>';
    echo '<th scope="row"><label>' . esc_html( $label ) . $req . '</label></th>';
    echo '<td>' . $field_html;
    if ( $desc ) {
        echo '<p class="description">' . esc_html( $desc ) . '</p>';
    }
    echo '</td></tr>';
}

/**
 * Main admin page output.
 */
function cpb_cox_builder_page() {
    ?>
    <div class="wrap cpb-wrap">

        <div class="cpb-header">
            <h1>Cox Page Builder</h1>
            <p>Fill in the fields below, then click <strong>Generate Claude Prompt</strong> at the bottom. Copy the output and paste it into Claude Code to build the page.</p>
        </div>

        <form id="cpb-form" autocomplete="off">

            <!-- ══ 1. PAGE BASICS ══════════════════════════════════════════ -->
            <?php cpb_section( '1. Page Basics', 'What is this page and what should it accomplish?' ); ?>

            <?php cpb_row( 'Page Title / Headline', '<input type="text" id="cpb_title" class="regular-text" placeholder="e.g. About our team">', 'This becomes the H1 on the page.', true ); ?>
            <?php cpb_row( 'URL Slug', '<input type="text" id="cpb_slug" class="regular-text" placeholder="e.g. about-us">', 'The part after yourdomain.com/ — no spaces, use hyphens.' ); ?>
            <?php cpb_row( 'Purpose / Goal', '<textarea id="cpb_purpose" rows="3" class="large-text" placeholder="e.g. Introduce the team and build trust with potential clients"></textarea>', 'What should a visitor understand or do after reading this page?' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 2. TEMPLATE SELECTOR ════════════════════════════════════ -->
            <?php cpb_section( '2. Choose a Template', 'Which layout fits this page? Select one and template-specific fields will appear below.' ); ?>

            <?php
            $templates = [
                'not-sure'     => 'Not Sure — Let Claude Recommend',
                'default'      => 'Default Page — simple text/content page',
                'full-width'   => 'Full Width Page — wide layout, tables, columns',
                'hero-content' => 'Hero + Content Page — big headline, then body content',
                'team'         => 'Team / About Page — founder bio, team cards',
                'faq'          => 'FAQ Page — accordion Q&A by category',
                'landing'      => 'Campaign Landing Page — no nav, single CTA (ads/email)',
                'case-study'   => 'Case Study — client story with metrics',
                'pricing'      => 'Pricing Page — 3-tier pricing cards',
            ];
            $radios = '<div class="cpb-template-radios">';
            foreach ( $templates as $val => $label ) {
                $checked = $val === 'not-sure' ? ' checked' : '';
                $radios .= '<label class="cpb-radio-label"><input type="radio" name="cpb_template" value="' . esc_attr( $val ) . '"' . $checked . '> ' . esc_html( $label ) . '</label>';
            }
            $radios .= '</div>';
            cpb_row( 'Template', $radios, '', true );
            ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 3. HERO SECTION ═════════════════════════════════════════ -->
            <?php cpb_section( '3. Hero Section', 'The top of the page — the first thing visitors see.' ); ?>

            <?php cpb_row( 'Eyebrow Label', '<input type="text" id="cpb_eyebrow" class="regular-text" placeholder="e.g. The People Behind The System">', 'Optional small red text that appears above the headline.' ); ?>
            <?php cpb_row( 'Hero Subheading', '<textarea id="cpb_subheading" rows="3" class="large-text" placeholder="e.g. 26 years of real-world execution — not theory, not templates."></textarea>', '1–2 sentences that appear below the headline.' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 4. MAIN CONTENT ════════════════════════════════════════ -->
            <?php cpb_section( '4. Main Content', 'Paste your copy here. Bullet points, rough notes, or full paragraphs all work — Claude will clean it up and format it.' ); ?>

            <?php cpb_row( 'Page Content', '<textarea id="cpb_content" rows="10" class="large-text" placeholder="Paste your copy, talking points, or bullet points here..."></textarea>', 'This becomes the body content of the page.' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 5. CTA BUTTONS ═════════════════════════════════════════ -->
            <?php cpb_section( '5. CTA Buttons', 'The action buttons on the page.' ); ?>

            <?php cpb_row( 'Primary Button Text', '<input type="text" id="cpb_cta1_text" class="regular-text" placeholder="e.g. Book a Discovery Call">' ); ?>
            <?php cpb_row( 'Primary Button URL', '<input type="text" id="cpb_cta1_url" class="regular-text" placeholder="e.g. https://calendly.com/... or /contact/">', 'Use a full URL or a relative path (e.g. /contact/).' ); ?>
            <?php cpb_row( 'Secondary Button Text', '<input type="text" id="cpb_cta2_text" class="regular-text" placeholder="Optional — e.g. View Our Work">' ); ?>
            <?php cpb_row( 'Secondary Button URL', '<input type="text" id="cpb_cta2_url" class="regular-text" placeholder="Optional">' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 6. IMAGES ══════════════════════════════════════════════ -->
            <?php cpb_section( '6. Images', 'Add image URLs from the media library. Claude will place them in the page.' ); ?>

            <?php
            for ( $i = 1; $i <= 3; $i++ ) {
                $field = '<div class="cpb-media-row">'
                    . '<input type="text" id="cpb_image_' . $i . '" class="large-text cpb-image-url" placeholder="Image URL will appear here after selecting from library">'
                    . '<button type="button" class="button cpb-media-btn" data-target="cpb_image_' . $i . '">Choose from Media Library</button>'
                    . '</div>';
                cpb_row( 'Image ' . $i, $field, $i === 1 ? 'Optional — leave blank if no images needed.' : '' );
            }
            ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 7. TEMPLATE-SPECIFIC: CASE STUDY ══════════════════════ -->
            <?php cpb_section( 'Case Study Details', 'Fill in the metrics and project info for this case study.', 'cpb-ts-case-study' ); ?>

            <?php cpb_row( 'Client / Project Name', '<input type="text" id="cpb_cs_client" class="regular-text" placeholder="e.g. Lakeside HVAC">' ); ?>
            <?php cpb_row( 'Industry', '<input type="text" id="cpb_cs_industry" class="regular-text" placeholder="e.g. Trades & Home Services">' ); ?>
            <?php cpb_row( 'Services Delivered', '<input type="text" id="cpb_cs_services" class="regular-text" placeholder="e.g. AI Automation · CRM Build · Email Sequences">' ); ?>
            <?php cpb_row( 'Project Timeline', '<input type="text" id="cpb_cs_timeline" class="regular-text" placeholder="e.g. 60 Days">' ); ?>
            <?php cpb_row( 'Result 1', '<input type="text" id="cpb_cs_r1v" class="small-text" placeholder="Value e.g. 3x" style="width:100px;margin-right:8px;"> <input type="text" id="cpb_cs_r1l" class="regular-text" placeholder="Label e.g. Lead Volume Increase">', 'Value (3x, 68%, $0) + Label (what it measures)' ); ?>
            <?php cpb_row( 'Result 2', '<input type="text" id="cpb_cs_r2v" class="small-text" placeholder="Value" style="width:100px;margin-right:8px;"> <input type="text" id="cpb_cs_r2l" class="regular-text" placeholder="Label">' ); ?>
            <?php cpb_row( 'Result 3', '<input type="text" id="cpb_cs_r3v" class="small-text" placeholder="Value" style="width:100px;margin-right:8px;"> <input type="text" id="cpb_cs_r3l" class="regular-text" placeholder="Label">' ); ?>
            <?php cpb_row( 'One-Line Result Summary', '<input type="text" id="cpb_cs_summary" class="large-text" placeholder="e.g. 3x leads. 68% faster follow-up. Zero new headcount.">', 'Shown in red under the hero headline (the "excerpt" / pull quote).' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 8. TEMPLATE-SPECIFIC: TEAM ════════════════════════════ -->
            <?php cpb_section( 'Team Members', 'Add up to 3 team member cards (beyond the founder bio).', 'cpb-ts-team' ); ?>

            <?php
            for ( $i = 1; $i <= 3; $i++ ) {
                $fields = '<div class="cpb-team-block">'
                    . '<input type="text" id="cpb_team' . $i . '_name" class="regular-text" placeholder="Full Name" style="margin-bottom:6px;display:block;">'
                    . '<input type="text" id="cpb_team' . $i . '_title" class="regular-text" placeholder="Role / Title" style="margin-bottom:6px;display:block;">'
                    . '<textarea id="cpb_team' . $i . '_bio" rows="3" class="large-text" placeholder="Brief bio..." style="margin-bottom:6px;"></textarea>'
                    . '<div class="cpb-media-row"><input type="text" id="cpb_team' . $i . '_photo" class="large-text cpb-image-url" placeholder="Photo URL"><button type="button" class="button cpb-media-btn" data-target="cpb_team' . $i . '_photo">Choose Photo</button></div>'
                    . '</div>';
                cpb_row( 'Team Member ' . $i, $fields );
            }
            ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 9. TEMPLATE-SPECIFIC: FAQ ══════════════════════════════ -->
            <?php cpb_section( 'FAQ Items', 'Add your questions and answers. You can add up to 8 pairs.', 'cpb-ts-faq' ); ?>

            <?php
            for ( $i = 1; $i <= 8; $i++ ) {
                $fields = '<input type="text" id="cpb_faq' . $i . '_q" class="large-text" placeholder="Question" style="margin-bottom:6px;display:block;">'
                    . '<textarea id="cpb_faq' . $i . '_a" rows="3" class="large-text" placeholder="Answer..."></textarea>';
                cpb_row( 'Q&amp;A ' . $i, $fields );
            }
            ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 10. TEMPLATE-SPECIFIC: PRICING ════════════════════════ -->
            <?php cpb_section( 'Pricing Tiers', 'Define up to 3 service tiers.', 'cpb-ts-pricing' ); ?>

            <?php
            $tier_labels = [ 1 => 'Starter', 2 => 'Action System (Featured)', 3 => 'Done-For-You' ];
            for ( $i = 1; $i <= 3; $i++ ) {
                $fields = '<div class="cpb-pricing-block">'
                    . '<input type="text" id="cpb_tier' . $i . '_name" class="regular-text" placeholder="Tier name e.g. ' . esc_attr( array_keys( $tier_labels ) )[ $i - 1 ] ?? '' . '"' style="margin-bottom:6px;display:block;">'
                    . '<input type="text" id="cpb_tier' . $i . '_price" class="regular-text" placeholder="Price e.g. From $2,500" style="margin-bottom:6px;display:block;">'
                    . '<input type="text" id="cpb_tier' . $i . '_period" class="regular-text" placeholder="Period e.g. one-time project" style="margin-bottom:6px;display:block;">'
                    . '<textarea id="cpb_tier' . $i . '_features" rows="5" class="large-text" placeholder="List features, one per line..." style="margin-bottom:6px;"></textarea>'
                    . '<label><input type="checkbox" id="cpb_tier' . $i . '_featured"> Mark this tier as featured (highlighted in red)</label>'
                    . '</div>';
                cpb_row( 'Tier ' . $i, $fields );
            }
            ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 11. TEMPLATE-SPECIFIC: LANDING PAGE ═══════════════════ -->
            <?php cpb_section( 'Landing Page Settings', 'Override the default CTA for this specific campaign.', 'cpb-ts-landing' ); ?>

            <?php cpb_row( 'CTA Button Text', '<input type="text" id="cpb_lp_cta_text" class="regular-text" placeholder="e.g. Claim Your Free AI Audit">', 'Leave blank to use the default CTA.' ); ?>
            <?php cpb_row( 'CTA Destination URL', '<input type="text" id="cpb_lp_cta_url" class="regular-text" placeholder="e.g. https://calendly.com/...">', 'Leave blank to use your site’s default CTA URL.' ); ?>
            <?php cpb_row( 'Campaign Source', '<input type="text" id="cpb_lp_source" class="regular-text" placeholder="e.g. Google Ads — AI Audit Campaign">', 'Optional note for your own reference — included in the prompt.' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ 12. STYLE NOTES ════════════════════════════════════════ -->
            <?php cpb_section( '12. Style Notes', 'Anything specific about layout, tone, or sections? Claude will take these into account.' ); ?>

            <?php cpb_row( 'Additional Instructions', '<textarea id="cpb_style_notes" rows="4" class="large-text" placeholder="e.g. Use a dark section for the stats, match the tone of the Solutions page, include a 2-column layout for the features..."></textarea>' ); ?>

            <?php cpb_section_end(); ?>

            <!-- ══ GENERATE BUTTON ═══════════════════════════════════════ -->
            <div class="cpb-generate-wrap">
                <button type="button" id="cpb-generate-btn" class="button button-primary button-hero">
                    Generate Claude Prompt
                </button>
                <p class="description">Fill in the fields above, then click to build your prompt.</p>
            </div>

            <!-- ══ OUTPUT ═════════════════════════════════════════════════ -->
            <div id="cpb-output-wrap" style="display:none;">
                <div class="cpb-output-header">
                    <h2>Your Claude Code Prompt</h2>
                    <p>Copy everything below and paste it into Claude Code.</p>
                    <button type="button" id="cpb-copy-btn" class="button button-primary">Copy to Clipboard</button>
                    <span id="cpb-copy-confirm" style="display:none; color:#00a32a; margin-left:12px; font-weight:600;">Copied!</span>
                </div>
                <textarea id="cpb-output" rows="30" class="large-text" readonly></textarea>
            </div>

        </form>
    </div>

    <!-- ══ STYLES ═══════════════════════════════════════════════════════════ -->
    <style>
    .cpb-wrap { max-width: 900px; }
    .cpb-header { background: #1d2327; color: #fff; padding: 24px 28px; border-radius: 4px; margin-bottom: 24px; }
    .cpb-header h1 { color: #fff; font-size: 24px; margin: 0 0 8px; }
    .cpb-header p { color: #c3c4c7; margin: 0; font-size: 14px; }
    .cpb-section { background: #fff; border: 1px solid #c3c4c7; border-radius: 4px; margin-bottom: 20px; overflow: hidden; }
    .cpb-section-title { background: #f6f7f7; border-bottom: 1px solid #c3c4c7; margin: 0; padding: 14px 20px; font-size: 15px; font-weight: 600; color: #1d2327; }
    .cpb-section-desc { margin: 0; padding: 8px 20px 0; color: #646970; font-size: 13px; }
    .cpb-section .form-table { margin: 0; padding: 8px 12px; }
    .cpb-section .form-table th { width: 200px; padding: 12px 10px; color: #1d2327; font-weight: 500; }
    .cpb-section .form-table td { padding: 10px; }
    .cpb-required { color: #d63638; margin-left: 2px; }

    /* ── TEMPLATE RADIOS ── */
    .cpb-template-radios { display: flex; flex-direction: column; gap: 8px; }
    .cpb-radio-label { display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer; padding: 8px 12px; border: 1px solid #ddd; border-radius: 3px; transition: background 0.15s, border-color 0.15s; }
    .cpb-radio-label:hover { background: #f6f7f7; border-color: #2271b1; }
    .cpb-radio-label input[type="radio"] { margin: 0; accent-color: #cc1111; }
    .cpb-radio-label:has(input:checked) { background: #fff8f8; border-color: #cc1111; color: #cc1111; font-weight: 600; }

    /* ── MEDIA PICKER ── */
    .cpb-media-row { display: flex; gap: 8px; align-items: center; }
    .cpb-media-row .large-text { flex: 1; }

    /* ── TEAM / PRICING BLOCKS ── */
    .cpb-team-block, .cpb-pricing-block { background: #f6f7f7; padding: 14px; border-radius: 3px; border: 1px solid #ddd; }

    /* ── TEMPLATE-SPECIFIC SECTIONS ── */
    [id^="cpb-ts-"] { display: none; }
    [id^="cpb-ts-"].cpb-ts-visible { display: block; }

    /* ── GENERATE BUTTON ── */
    .cpb-generate-wrap { background: #fff; border: 1px solid #c3c4c7; border-radius: 4px; padding: 24px 28px; margin-bottom: 20px; text-align: center; }
    .cpb-generate-wrap .description { margin: 10px 0 0; font-size: 13px; }
    #cpb-generate-btn { background: #cc1111; border-color: #aa0e0e; font-size: 16px; padding: 8px 32px; height: auto; }
    #cpb-generate-btn:hover { background: #aa0e0e; border-color: #880b0b; }

    /* ── OUTPUT ── */
    #cpb-output-wrap { background: #1d2327; border-radius: 4px; padding: 24px 28px; margin-bottom: 32px; }
    .cpb-output-header { margin-bottom: 16px; }
    .cpb-output-header h2 { color: #fff; margin: 0 0 6px; font-size: 18px; }
    .cpb-output-header p { color: #c3c4c7; margin: 0 0 14px; font-size: 13px; }
    #cpb-output { background: #2c3338; color: #f0f0f1; border-color: #3c434a; font-family: Consolas, monospace; font-size: 13px; line-height: 1.6; resize: vertical; }
    #cpb-copy-btn { background: #2271b1; border-color: #1d6296; }
    </style>

    <!-- ══ JAVASCRIPT ════════════════════════════════════════════════════════ -->
    <script>
    (function() {

        // ── TEMPLATE SHOW/HIDE ──────────────────────────────────────────────
        var templateSections = {
            'case-study': 'cpb-ts-case-study',
            'team':        'cpb-ts-team',
            'faq':         'cpb-ts-faq',
            'pricing':     'cpb-ts-pricing',
            'landing':     'cpb-ts-landing',
        };

        document.querySelectorAll('input[name="cpb_template"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                // Hide all
                Object.values(templateSections).forEach(function(id) {
                    var el = document.getElementById(id);
                    if (el) el.classList.remove('cpb-ts-visible');
                });
                // Show relevant one
                var sectionId = templateSections[this.value];
                if (sectionId) {
                    var el = document.getElementById(sectionId);
                    if (el) {
                        el.classList.add('cpb-ts-visible');
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });

        // ── MEDIA LIBRARY PICKER ────────────────────────────────────────────
        document.addEventListener('click', function(e) {
            if (!e.target.classList.contains('cpb-media-btn')) return;
            var targetId = e.target.getAttribute('data-target');
            var frame = wp.media({
                title: 'Select Image',
                button: { text: 'Use This Image' },
                multiple: false,
                library: { type: 'image' }
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                var input = document.getElementById(targetId);
                if (input) input.value = attachment.url;
            });
            frame.open();
        });

        // ── HELPERS ─────────────────────────────────────────────────────────
        function val(id) {
            var el = document.getElementById(id);
            return el ? el.value.trim() : '';
        }
        function checked(id) {
            var el = document.getElementById(id);
            return el ? el.checked : false;
        }
        function line(label, value) {
            if (!value) return '';
            return label + ': ' + value + '\n';
        }
        function block(label, value) {
            if (!value) return '';
            return label + ':\n' + value + '\n';
        }
        function divider() { return '\n' + '─'.repeat(50) + '\n'; }

        // ── GENERATE PROMPT ─────────────────────────────────────────────────
        document.getElementById('cpb-generate-btn').addEventListener('click', function() {

            var template = document.querySelector('input[name="cpb_template"]:checked');
            var templateVal  = template ? template.value : 'not-sure';
            var templateText = template ? template.parentNode.textContent.trim() : 'Not specified';

            var out = '';
            out += 'I need a new page built for my WordPress site.\n';
            out += '═'.repeat(52) + '\n\n';

            // PAGE BASICS
            out += 'PAGE BASICS\n';
            out += '─'.repeat(30) + '\n';
            out += line('Page title', val('cpb_title'));
            out += line('URL slug', val('cpb_slug'));
            out += block('Purpose', val('cpb_purpose'));
            out += '\n';

            // TEMPLATE
            out += 'TEMPLATE\n';
            out += '─'.repeat(30) + '\n';
            out += 'Selected: ' + templateText + '\n\n';

            // HERO
            var eyebrow    = val('cpb_eyebrow');
            var subheading = val('cpb_subheading');
            if (eyebrow || subheading) {
                out += 'HERO SECTION\n';
                out += '─'.repeat(30) + '\n';
                out += line('Eyebrow label', eyebrow);
                out += block('Subheading', subheading);
                out += '\n';
            }

            // MAIN CONTENT
            var content = val('cpb_content');
            if (content) {
                out += 'MAIN CONTENT\n';
                out += '─'.repeat(30) + '\n';
                out += content + '\n\n';
            }

            // CTA BUTTONS
            var cta1t = val('cpb_cta1_text'), cta1u = val('cpb_cta1_url');
            var cta2t = val('cpb_cta2_text'), cta2u = val('cpb_cta2_url');
            if (cta1t || cta2t) {
                out += 'CTA BUTTONS\n';
                out += '─'.repeat(30) + '\n';
                if (cta1t) out += 'Button 1: ' + cta1t + (cta1u ? ' → ' + cta1u : '') + '\n';
                if (cta2t) out += 'Button 2: ' + cta2t + (cta2u ? ' → ' + cta2u : '') + '\n';
                out += '\n';
            }

            // IMAGES
            var imgs = [];
            for (var i = 1; i <= 3; i++) {
                var url = val('cpb_image_' + i);
                if (url) imgs.push('Image ' + i + ': ' + url);
            }
            if (imgs.length) {
                out += 'IMAGES\n';
                out += '─'.repeat(30) + '\n';
                out += imgs.join('\n') + '\n\n';
            }

            // TEMPLATE-SPECIFIC SECTIONS
            if (templateVal === 'case-study') {
                out += 'CASE STUDY DETAILS\n';
                out += '─'.repeat(30) + '\n';
                out += line('Client / Project', val('cpb_cs_client'));
                out += line('Industry', val('cpb_cs_industry'));
                out += line('Services', val('cpb_cs_services'));
                out += line('Timeline', val('cpb_cs_timeline'));
                var r1v = val('cpb_cs_r1v'), r1l = val('cpb_cs_r1l');
                var r2v = val('cpb_cs_r2v'), r2l = val('cpb_cs_r2l');
                var r3v = val('cpb_cs_r3v'), r3l = val('cpb_cs_r3l');
                if (r1v || r1l) out += 'Result 1: ' + r1v + ' — ' + r1l + '\n';
                if (r2v || r2l) out += 'Result 2: ' + r2v + ' — ' + r2l + '\n';
                if (r3v || r3l) out += 'Result 3: ' + r3v + ' — ' + r3l + '\n';
                out += line('Pull quote / excerpt', val('cpb_cs_summary'));
                out += '\n';
            }

            if (templateVal === 'team') {
                out += 'TEAM MEMBERS\n';
                out += '─'.repeat(30) + '\n';
                for (var t = 1; t <= 3; t++) {
                    var tname  = val('cpb_team' + t + '_name');
                    var ttitle = val('cpb_team' + t + '_title');
                    var tbio   = val('cpb_team' + t + '_bio');
                    var tphoto = val('cpb_team' + t + '_photo');
                    if (tname || ttitle || tbio) {
                        out += 'Team Member ' + t + ':\n';
                        if (tname)  out += '  Name: '  + tname  + '\n';
                        if (ttitle) out += '  Title: ' + ttitle + '\n';
                        if (tbio)   out += '  Bio: '   + tbio   + '\n';
                        if (tphoto) out += '  Photo: ' + tphoto + '\n';
                    }
                }
                out += '\n';
            }

            if (templateVal === 'faq') {
                out += 'FAQ ITEMS\n';
                out += '─'.repeat(30) + '\n';
                for (var f = 1; f <= 8; f++) {
                    var fq = val('cpb_faq' + f + '_q');
                    var fa = val('cpb_faq' + f + '_a');
                    if (fq || fa) {
                        out += 'Q' + f + ': ' + fq + '\n';
                        out += 'A' + f + ': ' + fa + '\n\n';
                    }
                }
            }

            if (templateVal === 'pricing') {
                out += 'PRICING TIERS\n';
                out += '─'.repeat(30) + '\n';
                for (var p = 1; p <= 3; p++) {
                    var pname     = val('cpb_tier' + p + '_name');
                    var pprice    = val('cpb_tier' + p + '_price');
                    var pperiod   = val('cpb_tier' + p + '_period');
                    var pfeatures = val('cpb_tier' + p + '_features');
                    var pfeat     = checked('cpb_tier' + p + '_featured');
                    if (pname || pprice) {
                        out += 'Tier ' + p + (pfeat ? ' [FEATURED]' : '') + ': ' + pname + ' — ' + pprice;
                        if (pperiod) out += ' (' + pperiod + ')';
                        out += '\n';
                        if (pfeatures) out += 'Features:\n' + pfeatures + '\n';
                        out += '\n';
                    }
                }
            }

            if (templateVal === 'landing') {
                var lct = val('cpb_lp_cta_text'), lcu = val('cpb_lp_cta_url'), lcs = val('cpb_lp_source');
                if (lct || lcu || lcs) {
                    out += 'LANDING PAGE SETTINGS\n';
                    out += '─'.repeat(30) + '\n';
                    out += line('CTA button text override', lct);
                    out += line('CTA URL override', lcu);
                    out += line('Campaign source note', lcs);
                    out += '\n';
                }
            }

            // STYLE NOTES
            var notes = val('cpb_style_notes');
            if (notes) {
                out += 'STYLE / LAYOUT NOTES\n';
                out += '─'.repeat(30) + '\n';
                out += notes + '\n\n';
            }

            out += '═'.repeat(52) + '\n';
            out += 'Please build this page, push to git, and confirm when done.\n';

            // Show output
            var outputWrap = document.getElementById('cpb-output-wrap');
            var outputArea = document.getElementById('cpb-output');
            outputArea.value = out;
            outputWrap.style.display = 'block';
            outputWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // ── COPY TO CLIPBOARD ────────────────────────────────────────────────
        document.getElementById('cpb-copy-btn').addEventListener('click', function() {
            var output = document.getElementById('cpb-output');
            output.select();
            output.setSelectionRange(0, 99999); // Mobile
            document.execCommand('copy');
            // Modern API fallback
            if (navigator.clipboard) {
                navigator.clipboard.writeText(output.value);
            }
            var confirm = document.getElementById('cpb-copy-confirm');
            confirm.style.display = 'inline';
            setTimeout(function() { confirm.style.display = 'none'; }, 3000);
        });

    })();
    </script>
    <?php
}
