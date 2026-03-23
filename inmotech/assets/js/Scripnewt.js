jQuery(document).ready(function(){
    
    if(typeof(Cookies.get('shortlist')) != "undefined" && Cookies.get('shortlist') != ""){
      jQuery('.shortlist_counter').html(Cookies.get('shortlist').split(',').length);
    }else{
        jQuery('.shortlist_counter').html('0');
    }

  jQuery(document).on('click','.add_shortlist',function(){
    var shortlist = Cookies.get('shortlist');
    if(typeof(shortlist) != "undefined" && shortlist !== null && shortlist !== ""){

      var ref = jQuery(this).data('ref');
      shortlist = Cookies.get('shortlist').split(',');

      if(jQuery.inArray(ref,shortlist) != -1 ){
        shortlist.splice( jQuery.inArray(ref,shortlist), 1 );
        jQuery(this).html(jQuery(this).data('label-add'));
      }else{
        shortlist.push(ref);
        jQuery(this).html(jQuery(this).data('label-remove'));
      }
      shortlist = shortlist.join(',');

    }else{
      shortlist = jQuery(this).data('ref');
      jQuery(this).html(jQuery(this).data('label-remove'));
    }

    Cookies.set('shortlist',shortlist, { expires: 7 , path: '/' });

        var shortlistCount = 0;
        if(shortlist != "")
            shortlistCount = shortlist.split(',').length;

      jQuery('.shortlist_counter').html(shortlistCount);
      jQuery(parent.document).find('.shortlist_counter').html(shortlistCount);
    })
    });
