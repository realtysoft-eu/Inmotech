<div class="is__holder">
    <ul id="image-gallery" class="gallery list-unstyled cS-hidden">
        <?php if( isset($property->images) ){ 
            foreach($property->images as $image): ?>
                <li data-thumb="<?php echo $image->src; ?>"> <img src="<?php echo $image->src; ?>" /></li>
            <?php endforeach; 
        } ?>
    </ul>
    <div class="popup-gallery">
        <?php if( isset($property->images) ){ 
            foreach ($property->images as $image) : ?>
                <a href="<?php echo $image->src; ?>" title="">
                    <img src="<?php echo $image->src; ?>" width="75" height="75">
                </a>
            <?php endforeach;
        } ?>
    </div>
</div>

<script>
// jQuery(document).ready(function($){
    jQuery('#image-gallery').lightSlider({
        gallery:true,
        item:1,
        thumbItem:9,
        slideMargin: 0,
        speed:500,
        auto:false,
        loop:true,
        onSliderLoad: function() {
            jQuery('#image-gallery').removeClass('cS-hidden');
        }  
    });

    jQuery('.popup-gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        tLoading: 'Loading image #%curr%...',
        mainClass: 'mfp-img-mobile',
        gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0,1] // Will preload 0 - before current, and 1 after the current image
        },
        image: {
            tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
            titleSrc: function(item) {
                return item.el.attr('title') + '<small></small>';
            }
        }
    });
// });
</script>