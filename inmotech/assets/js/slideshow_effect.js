jQuery(document).ready(function(){
 jQuery( "#prev_image" ).click(function(){
  prev();
 });
 jQuery( "#next_image" ).click(function(){
  next();
 });
});

// Write all the names of images in slideshow

var images = [];
var mynumber = 300;
for(var i=1; i<=mynumber; i++) {
  $a = arr.push("" + i);
}
console.log($a);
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
  jQuery( '#slideshow_image' ).attr( 'src' , images[prev_val]+'.jpg' );
  document.getElementById( "img_no" ).value = prev_val;
 });
 jQuery( '#slideshow_image' ).fadeIn(1000);
}

function next()
{
  console.log('test forward');
 jQuery( '#slideshow_image' ).fadeOut(300,function()
 {
  var next_val = document.getElementById( "img_no" ).value;
  var next_val = Number(next_val)+1;
  if(next_val >= images.length)
  {
   next_val = 0;
  }
  jQuery( '#slideshow_image' ).attr( 'src' , images[next_val]+'.jpg' );
  document.getElementById( "img_no" ).value = next_val;
 });
 jQuery( '#slideshow_image' ).fadeIn(1000);
}
