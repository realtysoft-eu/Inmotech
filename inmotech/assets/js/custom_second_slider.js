jQuery(document).ready(function(){
 jQuery( "#prev_image" ).click(function(){
  prev();
 });
 jQuery( "#next_image" ).click(function(){
  next();
 });
});
//............
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById("slideshow_image");
var modalImg = document.getElementById("img01");
img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
// Write all the names of images in slideshow
var images =[  <?php foreach($property->images as $image)
  {?>
  "<?php echo $image->src; ?>" ,
<?php 
}
?> 
]

console.log(images);
jQuery(document).on('click', '[data-toggle="lightbox"]', function(event) {
                event.preventDefault();
                jQuery(this).ekkoLightbox();
            });
function prev()
{
  console.log('test');
 jQuery( '#slideshow_image' ).fadeOut(300,function()
 {
  var prev_val = document.getElementById( "img_no" ).value;
  var prev_val = Number(prev_val) - 1;
  if(prev_val <= -1)
  {
   prev_val = images.length - 1;
  }
  jQuery( '#slideshow_image' ).attr( 'src' , images[prev_val] );
  document.getElementById( "img_no" ).value = prev_val;
 });
 jQuery( '#slideshow_image' ).fadeIn(1000);
}

function next()
{
  console.log('test forward');
 jQuery( '#slideshow_image' ).fadeOut(1,function()
 {
  var next_val = document.getElementById( "img_no" ).value;
  var next_val = Number(next_val)+1;
  if(next_val >= images.length)
  {
   next_val = 0;
  }
  jQuery( '#slideshow_image' ).attr( 'src' , images[next_val] );
  document.getElementById( "img_no" ).value = next_val;
 });
 jQuery( '#slideshow_image' ).fadeIn(1000);
}


