<?php
$sectionId = 'image-text-list-section-' . (int) ($post->id ?? 0);
$titleId = $sectionId . '-title';
$eyebrow = $block['eyebrow'] ?? '';
$title = $post->title ?? '';
$description = $block['description'] ?? '';
$image = $block['image'] ?? null;
$items = array_values(array_filter(
    is_array($block['items'] ?? null) ? $block['items'] : [],
    static fn(mixed $item): bool => is_scalar($item) && trim((string) $item) !== '',
));
$link = $block['link'] ?? null;
?>

<section id="<?= e($sectionId) ?>" class="family-training-section home-post-section" aria-labelledby="<?= e($titleId) ?>">
    <div class="family-training-section__inner<?= empty($image['src']) ? ' family-training-section__inner--text-only' : '' ?>">
        <?php if (!empty($image['src'])): ?>
            <div class="family-training-section__media">
                <img src="<?= e($image['src']) ?>" alt="<?= e($image['alt'] ?? '') ?>" loading="lazy" decoding="async">
            </div>
        <?php endif ?>

        <div class="family-training-section__content">
            <div class="home-section-heading">
                <?php if ($eyebrow !== ''): ?>
                    <p class="family-training-section__eyebrow home-section-eyebrow"><?= e($eyebrow) ?></p>
                <?php endif ?>

                <?php if ($title !== ''): ?>
                    <h2 class="home-section-title" id="<?= e($titleId) ?>"><?= e($title) ?></h2>
                <?php endif ?>
            </div>

            <?php if ($description !== ''): ?>
                <p class="family-training-section__lead"><?= e($description) ?></p>
            <?php endif ?>

            <?php if ($items): ?>
                <ul class="family-training-section__list">
                    <?php foreach ($items as $item): ?>
                        <li>
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            <span><?= e($item) ?></span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>

            <?php if (!empty($link['url']) && !empty($link['label'])): ?>
                <a class="family-training-section__cta" href="<?= e($link['url']) ?>">
                    <?= e($link['label']) ?>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endif ?>
        </div>
    </div>
</section>
