<?php
require_once __DIR__.'/news-lib.php';
function bma_head(string $title,array $og=[]): void { header("X-Content-Type-Options: nosniff"); header("Referrer-Policy: strict-origin-when-cross-origin"); header("X-Frame-Options: DENY"); ?>
<!doctype html><html lang="en-GB"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=bma_h($title)?> | Be More Amy</title>
<link rel="stylesheet" href="news.css?v=1">
<?php foreach($og as $key=>$value): ?><meta property="<?=bma_h($key)?>" content="<?=bma_h($value)?>"><?php endforeach; ?>
<script src="news.js?v=1" defer></script></head><body>
<header class="masthead"><div class="mast-inner">
<details class="mast-menu"><summary><img src="../menu.svg" alt=""> Menu</summary><nav class="mast-dropdown" aria-label="Site navigation"><a href="index.html">Latest stories</a><a href="share-story.php">Share your story</a><a href="amy.php">About Amy</a><a href="charities.php">Our charities</a><div class="archive-label">2026 coastal path relay</div><a href="challenge.php">Event overview</a><a href="route.php">Route &amp; legs</a><a href="signup-status.php">Teams and participants</a><a href="tracker.php">Baton journey</a><a href="gallery.php">Photo gallery</a><a href="faqs.php">Event FAQs</a><a href="../wildcat/">Wildcat Hop game</a><a href="contact.php">Contact us</a></nav></details>
<a class="mast-logo" href="index.html" aria-label="Be More Amy home"><img src="../BMAlogo.svg" alt="Be More Amy"></a><div class="mast-right"><a class="button" href="share-story.php">Share a story</a></div>
</div></header><div style="background:#3d5847;color:white;text-align:center;padding:8px;font-weight:bold;font-size:.85rem">PRIVATE TEST SITE · Not the live website</div><?php }
function bma_foot(): void { ?>
<footer class="site-footer"><div class="footer-links"><a href="amy.php">About Amy</a><a href="contact.php">Contact</a><a href="privacy-news.php">Story privacy</a></div><p>In memory of Cdr Amy Francesca Gilmore MBE RN</p></footer></body></html><?php }
function bma_notice(string $message,bool $error=false): void { ?><div class="notice<?=$error?' error':''?>" role="<?=$error?'alert':'status'?>"><?=bma_h($message)?></div><?php }
function bma_fields(array $s=[],bool $edit=false): void {
 $links=isset($s['links'])?implode("\n",json_decode($s['links'],true)?:[]):'';
 $yt=isset($s['youtube_id'])?'https://www.youtube.com/watch?v='.$s['youtube_id']:'';
 ?>
<div class="form-grid">
<div class="field"><label for="author">Your name *</label><input id="author" name="author" required maxlength="120" value="<?=bma_h($s['author']??'')?>" autocomplete="name"></div>
<div class="field"><label for="email">Email address <?=$edit?'':'*'?></label><input type="email" id="email" name="email" <?=$edit?'':'required'?> maxlength="254" value="<?=bma_h($s['email']??'')?>" autocomplete="email"><small>Private; used only for moderation and publication updates.</small></div>
</div>
<label class="check"><input type="checkbox" name="anonymous" <?=!empty($s['anonymous'])?'checked':''?>> Publish my story anonymously.</label>
<div class="field"><label for="headline">Headline *</label><input name="headline" id="headline" required maxlength="160" value="<?=bma_h($s['headline']??'')?>"></div>
<div class="field"><label for="category">Category *</label><select id="category" name="category" required><option value="">Choose a category</option><?php foreach(BMA_CATEGORIES as $cat): ?><option <?=($s['category']??'')===$cat?'selected':''?> value="<?=bma_h($cat)?>"><?=bma_h($cat)?></option><?php endforeach; ?></select></div>
<div class="field"><label for="summary">Short introduction</label><textarea name="summary" id="summary" maxlength="320" rows="3"><?=bma_h($s['summary']??'')?></textarea><small>Optional. A summary will be created from the story if left blank.</small></div>
<div class="field"><label for="body">Your story *</label><textarea name="body" id="body" class="story-text" required maxlength="20000"><?=bma_h($s['body']??'')?></textarea><small>Write in paragraphs. Please tell us how this connects to Amy or her legacy.</small></div>
<div class="field"><label for="links">Fundraising and other relevant links</label><textarea id="links" name="links" rows="3" maxlength="5000" placeholder="https://www.justgiving.com/…"><?=bma_h($links)?></textarea><small>Up to five links, one per line.</small></div>
<div class="field"><label for="youtube">YouTube video link (optional)</label><input type="url" name="youtube" id="youtube" maxlength="1000" value="<?=bma_h($yt)?>"><small>Either link to a YouTube video or upload one video, not both.</small></div>
<?php if(!$edit): ?>
<div class="field"><label for="photos">Photographs (1–5) *</label><input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required><small>JPG, PNG or WebP, up to 10 MB each and 24 megapixels. The first photo is the main image. If you want to share a video, choose a photo or screenshot as well.</small><div class="preview-grid" id="photo-previews"></div></div>
<div class="field"><label for="video">Video upload (optional)</label><input id="video" name="video" type="file" accept="video/mp4,video/webm"><small>MP4 (recommended) or WebM, up to 50 MB. Please check that your video plays on your device before uploading.</small></div>
<?php endif; ?>
<?php }
