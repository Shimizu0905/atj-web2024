<!-- share -->
<div class="post_share">
<h4 class="txt_en">SHARE</h4>
<div class="sharebtn">
    
<div class="copyurl">
<input id="tagText" type="text" value="<?php the_permalink(); ?>" hidden readonly />
<button id="copyButton" class="copyButton"></button>
<div id="message"><p>リンクをコピーしました</p></div>
</div>

<a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank"><i class="ri-facebook-fill"></i></a>
<a href="http://twitter.com/share?text=<?php echo urlencode(the_title_attribute('echo=0')); ?>&url=<?php the_permalink(); ?>" target="_blank"><i class="ri-twitter-x-line"></i></a>
<a href="https://social-plugins.line.me/lineit/share?url=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="ri-line-fill"></i></a>
</div>
</div>
<!-- //share -->