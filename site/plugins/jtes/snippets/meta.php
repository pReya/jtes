<?php
/**
 * Title, description, robots, canonical, Open Graph and X tags.
 * Articles (set, festival) bring their own description and cover;
 * everything else falls back to the SEO settings of the site.
 * esc() in html context is enough here, every attribute is quoted.
 *
 * @var Kirby\Cms\Page $page
 * @var Kirby\Cms\Site $site
 */
$isArticle = in_array($page->intendedTemplate()->name(), ['set', 'festival'], true);

$title = $page->isHomePage()
	? $site->metaTitle()->or($site->title())->value()
	: $page->title() . ' – ' . $site->title();

$description = match (true) {
	$isArticle => $page->teaser(160),
	default    => $site->metaDescription()->or($site->slogan())->or($site->title())->value(),
};

// og:image must be a widely supported format, so no webp here
$image    = ($isArticle ? $page->content()->get('cover')->toFile() : null) ?? $site->metaImage()->toFile();
$ogImage  = $image?->thumb(['width' => 1200, 'height' => 630, 'crop' => true, 'format' => 'jpg']);
$imageAlt = $image?->alt()->or($page->title())->value();

$robots  = $site->indexable()->toBool(default: true) ? 'index, follow, max-image-preview:large' : 'noindex, nofollow';
$twitter = trim($site->twitterSite()->value() ?? '');
$twitter = $twitter !== '' ? '@' . ltrim($twitter, '@') : null;
?>
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($description) ?>">
<meta name="robots" content="<?= $robots ?>">
<link rel="canonical" href="<?= $page->url() ?>">

<meta property="og:site_name" content="<?= esc($site->title()) ?>">
<meta property="og:locale" content="de_DE">
<meta property="og:type" content="<?= $isArticle ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= esc($page->isHomePage() ? $title : $page->title()) ?>">
<meta property="og:description" content="<?= esc($description) ?>">
<meta property="og:url" content="<?= $page->url() ?>">
<?php if ($ogImage): ?>
<meta property="og:image" content="<?= $ogImage->url() ?>">
<meta property="og:image:width" content="<?= $ogImage->width() ?>">
<meta property="og:image:height" content="<?= $ogImage->height() ?>">
<meta property="og:image:alt" content="<?= esc($imageAlt) ?>">
<?php endif ?>
<?php if ($isArticle): ?>
<meta property="article:published_time" content="<?= date('c', $page->date()->toTimestamp()) ?>">
<?php endif ?>

<meta name="twitter:card" content="<?= $ogImage ? 'summary_large_image' : 'summary' ?>">
<?php if ($twitter): ?>
<meta name="twitter:site" content="<?= esc($twitter) ?>">
<?php endif ?>
