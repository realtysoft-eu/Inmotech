<?php
/*
 * Template name: View PDF (inmotech)
 *
*/

if( isset($_POST['pdf_link']) && !empty(trim($_POST['pdf_link'])) ){

   $pdf_link = $_POST['pdf_link'];

   echo '<html><body style="margin:0;padding:0;box-sizing:border-box;"><iframe src="'.$pdf_link.'" frameborder="0" style="width:100%;height:100%;position:absolute;"></iframe></body></html>';

}