<?php
/**
 * Module: Styled Text Box
 * Reusable two-tone dashed card box(es) matching the Waklert Australia design system.
 * Mobile-first responsive spacing and clean contrast on both light and dark navy variants.
 */

if (waklert_module_is_empty()) {
    return;
}

$badge          = trim((string) get_sub_field('badge'));
$heading        = trim((string) get_sub_field('heading'));
$content        = (string) get_sub_field('content');
$second_badge   = trim((string) get_sub_field('second_box_badge'));
$second_heading = trim((string) get_sub_field('second_box_heading'));
$second_content = (string) get_sub_field('second_box_content');
$style          = (string) (get_sub_field('style') ?: 'light');
$width          = (string) (get_sub_field('width') ?: 'default');

$has_first  = waklert_has_content($heading) || waklert_has_content(wp_kses_post($content));
$has_second = waklert_has_content($second_badge) || waklert_has_content($second_heading) || waklert_has_content(wp_kses_post($second_content));

if (!$has_first && !$has_second) {
    return;
}

$max_width_class = match ($width) {
    'narrow' => 'max-w-5xl',
    'wide'   => 'max-w-none',
    default  => 'max-w-7xl',
};

$is_navy = ($style === 'navy');

$card_classes = $is_navy
    ? 'relative isolate min-w-0 overflow-hidden rounded-2xl md:rounded-3xl bg-[#0c4161] border-2 border-dashed border-sky-400/50 text-white shadow-lg flex flex-col'
    : 'relative isolate min-w-0 overflow-hidden rounded-2xl md:rounded-3xl bg-white border-2 border-dashed border-sky-300/80 hover:border-[#0c4161] text-slate-900 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col';

$header_classes = $is_navy
    ? 'relative z-10 px-5 sm:px-7 md:px-9 pt-5 sm:pt-7 pb-4 border-b-2 border-dashed border-sky-400/30 bg-[#082c42]/50'
    : 'relative z-10 px-5 sm:px-7 md:px-9 pt-5 sm:pt-7 pb-4 border-b-2 border-dashed border-sky-200/80 bg-gradient-to-r from-[#f0f6fa] via-[#eef5fa] to-white';

$badge_classes = $is_navy
    ? 'inline-flex items-center gap-1.5 rounded-full bg-amber-400 text-slate-950 text-[11px] font-black uppercase tracking-widest px-3 py-1 mb-2.5 shadow-xs'
    : 'inline-flex items-center gap-1.5 rounded-full bg-amber-100/90 text-amber-900 border border-amber-300 text-[11px] font-black uppercase tracking-widest px-3 py-1 mb-2.5 shadow-xs';

$heading_classes = $is_navy
    ? 'font-heading text-xl sm:text-2xl md:text-3xl font-black text-white tracking-tight leading-snug'
    : 'font-heading text-xl sm:text-2xl md:text-3xl font-black text-[#0c4161] tracking-tight leading-snug';

$body_classes = 'relative z-10 px-5 sm:px-7 md:px-9 py-5 sm:py-7 flex-1';

// Clean blockquote reset inside Styled Text Box so pasted quotes never create a nested cream box-in-box
$blockquote_reset = $is_navy
    ? '[&_blockquote]:!bg-transparent [&_blockquote]:!border-0 [&_blockquote]:!border-l-4 [&_blockquote]:!border-l-amber-400 [&_blockquote]:!shadow-none [&_blockquote]:!rounded-none [&_blockquote]:!py-0.5 [&_blockquote]:!pl-4 [&_blockquote]:!pr-0 [&_blockquote]:!my-4 [&_blockquote]:!not-italic [&_blockquote]:!text-white/90'
    : '[&_blockquote]:!bg-transparent [&_blockquote]:!border-0 [&_blockquote]:!border-l-4 [&_blockquote]:!border-l-sky-400 [&_blockquote]:!shadow-none [&_blockquote]:!rounded-none [&_blockquote]:!py-0.5 [&_blockquote]:!pl-4 [&_blockquote]:!pr-0 [&_blockquote]:!my-4 [&_blockquote]:!not-italic [&_blockquote]:!text-slate-700';

$prose_classes = $is_navy
    ? 'prose prose-invert max-w-none prose-headings:font-heading prose-headings:font-bold text-white [&_h1]:!text-white [&_h2]:!text-white [&_h3]:!text-amber-300 [&_h4]:!text-white [&_strong]:!text-white [&_b]:!text-white [&_p]:!text-white/90 [&_p]:!text-[15px] [&_p]:sm:!text-base [&_p]:!leading-relaxed [&_li]:!text-white/90 [&_li]:!text-[15px] [&_li]:sm:!text-base [&_li]:!leading-relaxed [&_li::marker]:!text-amber-400 [&_a]:!text-amber-300 [&_a:hover]:!text-white [&>*:first-child]:mt-0 [&>*:last-child]:mb-0 ' . $blockquote_reset
    : 'prose prose-slate max-w-none prose-headings:font-heading prose-headings:font-bold [&_h2]:text-[#0c4161] [&_h3]:text-[#0c4161] [&_strong]:text-slate-900 prose-a:text-[#0c4161] hover:prose-a:text-sky-700 [&_p]:text-[15px] [&_p]:sm:text-base [&_p]:leading-relaxed [&_li]:text-[15px] [&_li]:sm:text-base [&_li]:leading-relaxed [&_li::marker]:text-[#0c4161] [&>*:first-child]:mt-0 [&>*:last-child]:mb-0 ' . $blockquote_reset;

$grid_classes = ($has_first && $has_second)
    ? 'grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 items-stretch'
    : '';
?>
<section class="py-8 sm:py-10 md:py-14 bg-gradient-to-b from-[#f8fafc] via-[#eff6fb] to-[#f8fafc] bg-pattern-dots border-t-2 border-solid border-sky-200/80 relative isolate overflow-hidden" data-testid="styled-text-box">
    <div class="w-full <?= esc_attr($max_width_class) ?> mx-auto px-4 sm:px-6 relative z-10">
        <div class="<?= esc_attr($grid_classes) ?>">
            <?php if ($has_first): ?>
                <div class="<?= esc_attr($card_classes) ?>">
                    <?php if ($is_navy && function_exists('waklert_output_pattern_rings')) waklert_output_pattern_rings(); ?>
                    <?php if (waklert_has_content($badge) || waklert_has_content($heading)): ?>
                        <div class="<?= esc_attr($header_classes) ?>">
                            <?php if (waklert_has_content($badge)): ?>
                                <span class="<?= esc_attr($badge_classes) ?>"><?= esc_html($badge) ?></span>
                            <?php endif; ?>
                            <?php if (waklert_has_content($heading)): ?>
                                <h2 class="<?= esc_attr($heading_classes) ?>"><?= esc_html($heading) ?></h2>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (waklert_has_content(wp_kses_post($content))): ?>
                        <div class="<?= esc_attr($body_classes) ?>">
                            <div class="<?= esc_attr($prose_classes) ?>">
                                <?= wp_kses_post($content) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($has_second): ?>
                <div class="<?= esc_attr($card_classes) ?>">
                    <?php if ($is_navy && function_exists('waklert_output_pattern_rings')) waklert_output_pattern_rings(); ?>
                    <?php if (waklert_has_content($second_badge) || waklert_has_content($second_heading)): ?>
                        <div class="<?= esc_attr($header_classes) ?>">
                            <?php if (waklert_has_content($second_badge)): ?>
                                <span class="<?= esc_attr($badge_classes) ?>"><?= esc_html($second_badge) ?></span>
                            <?php endif; ?>
                            <?php if (waklert_has_content($second_heading)): ?>
                                <h2 class="<?= esc_attr($heading_classes) ?>"><?= esc_html($second_heading) ?></h2>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (waklert_has_content(wp_kses_post($second_content))): ?>
                        <div class="<?= esc_attr($body_classes) ?>">
                            <div class="<?= esc_attr($prose_classes) ?>">
                                <?= wp_kses_post($second_content) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
