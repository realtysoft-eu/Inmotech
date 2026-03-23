if(!window.jQuery) {
  var script = document.createElement('script');
  script.type = "text/javascript";
  script.src = "path/to/jQuery";
  document.getElementsByTagName('head')[0].appendChild(script);
}

// Validation of contact form
jQuery(function() {
  jQuery("#property_contact").validate({
    
    rules: {
      name: "required",
      email: {
        required: true,
        email: true
      },
      phone: {
        required: true,
        minlength: 9,
        maxlength: 14
      }
    },
  
    messages: {
      name: "Please enter your Name",
      phone: {
        required: "Please provide a Phone Number",
        minlength: "Your Phone number must be 10 characters long"
      },
      email: "Please enter a valid email address"
    },
    submitHandler: function(form) {
      
      formData = jQuery('#property_contact').serialize();
      jQuery.ajax({
          type : "POST",
          url : ajaxScript.ajaxurl,
          data:{
              action:'inmolink_propertydetail_datapost',
              formData:formData,
          },
          success: function(data) {
              jQuery('#contactform').html(data);
             
          }
      });

    }
  });
});

jQuery(document).ready(function($) {
  var sURLVariables = decodeURIComponent(window.location.search.substring(1)).split('&');
  //console.log(sURLVariables);
  var sParameterName, i;

  for (i = 0; i < sURLVariables.length; i++) {
    sParameterName = sURLVariables[i].split('=');
    if( sParameterName[0].search("\\[") != -1 ){
      var name = sParameterName[0].split("[");
      jQuery('select[multiple][name="'+name[0]+'[]"] [value="'+sParameterName[1]+'"]').attr('selected','selected');
      jQuery('select[multiple][name="search_location_2[]"] [value="costa-del-sol-east-benagalbon"]').attr('selected','selected');
    }
  }
});


jQuery(document).ready(function() {
  jQuery(document).on('change','#details',function(){
    var form = jQuery(this);
    form.find('input[type=submit]').each(function(e){jQuery(this).val(jQuery(this).data('label') + ' (...)' ) })
    var q =  jQuery( this ).serialize() ;
    console.log(q);
    jQuery.ajax({
      type : "POST",
      url : ajaxScript.ajaxurl,
      dataType: "json",
      data:{
          action:'GetInstantdResponse',
          get_args:q,
      },
      success: function(data) {
        form.find('input[type=submit]').each(function(e){
          jQuery(this).val(jQuery(this).data('label') + ' ('+ data.count +')' );
        });
        //jQuery('input#submit').val('Submit(' +data.count+ ')');
      }
    });
  })

  jQuery(document).on('change','#details.autosubmit',function(){
    var form = jQuery(this);
    form.submit();
  })

  jQuery("#someclass").click(function(e) {
    e.preventDefault();
    e.stopPropagation(); 
  });
});


jQuery(document).ready(function(){
  jQuery('select.statuslist_b').on('change',function(){

    var status = jQuery(this).val();
    jQuery.ajax({
      type : "POST",
      url : ajaxScript.ajaxurl,
      data:{ action:'GetInstantdResponse_b', priceToggle:1, status:status, search_type:'b' },
      success: function(togglePrice) {
        // console.log(togglePrice);
        var togglePrice = JSON.parse(togglePrice);
        if(togglePrice) {
          //min price list
          jQuery('.min_pricelist_maindv').children('label').remove();
          jQuery('.min_pricelist_maindv').append(togglePrice.list_price_min);
          //max price list
          jQuery('.max_pricelist_maindv').children('label').remove();
          jQuery('.max_pricelist_maindv').append(togglePrice.list_price_max);
          updatelabels_price();
          jQuery(".property_dv .property_dv_inr").replaceWith('<div class="dv_inr property_dv_inr" style="display:none;">'+togglePrice.types_content+'</div>');
          jQuery(".PropertyType").multiselect({
            noneSelectedText: togglePrice.type_label,
            selectedList:1,
          }).multiselectfilter();
          jQuery(".location_dv .location_dv_inr").replaceWith('<div class="dv_inr location_dv_inr" style="display:none;">'+togglePrice.locations_content+'</div>');
          jQuery(".search_location_2").multiselect({
            noneSelectedText: togglePrice.sublocation_label,
            selectedList:1,
          }).multiselectfilter();
          jQuery(".LocationType").multiselect({
            noneSelectedText: togglePrice.location_label,
            selectedList:1,
          }).multiselectfilter();
          cinit();
          onsearch_func();
        }
      }
    });

  });

  jQuery('select.statuslist_a').on('change',function(){

    var status = jQuery(this).val();
    jQuery.ajax({
      type : "POST",
      url : ajaxScript.ajaxurl,
      data:{action:'GetInstantdResponse',priceToggle:1,status:status,search_type:'a'},
      success: function(togglePrice) {
        var togglePrice = JSON.parse(togglePrice)
        if(togglePrice){
          jQuery('#list_price_min').children('option').remove();
          jQuery('#list_price_min').append(togglePrice.list_price_min);
          //jQuery('#list_price_min').multiselect('refresh');
          jQuery('#list_price_max').children('option').remove();
          jQuery('#list_price_max').append(togglePrice.list_price_max);
          //jQuery('#list_price_max').multiselect('refresh');
          jQuery("select[name='type[]']").replaceWith(togglePrice.types_content);
          jQuery(".PropertyType").multiselect({
            noneSelectedText: togglePrice.type_label,
            selectedList:1,
          }).multiselectfilter();
          jQuery('#search_location_1').replaceWith(togglePrice.search_location_1);
          jQuery('#search_location_2').replaceWith(togglePrice.search_location_2);
          jQuery(".search_location_2").multiselect({
            noneSelectedText: togglePrice.sublocation_label,
            selectedList:1,
          }).multiselectfilter();
          jQuery(".LocationType").multiselect({
            noneSelectedText: togglePrice.location_label,
            selectedList:1,
          }).multiselectfilter();
          ajaxcall();
        }
      }
    });

  });
});

function ajaxcall(){
  jQuery('select[name^="search_location_"]').on('change',function(){
    
    //Remove children from previous location:
    jQuery(this).nextAll('select[name^="search_location_"]').children('option').remove();

    //compatible with multiselect:
    if(typeof(jQuery(this).multiselect) != 'undefined')
    {
      jQuery(this).nextAll('select[name^="search_location_"]').last().multiselect('refresh');
    }

    //Set value of selected location to hidden location field

    jQuery(this).closest('form').find('[name=location]').attr('value',this.value)

    jQuery(this).closest('form').find('[name="location[]"]').children('option').remove();
    var new_options = jQuery(this).children('option:selected').clone();

    jQuery(this).closest('form').find('[name="location[]"]').append(new_options);
    jQuery(this).closest('form').find('[name="location[]"]').children('option').prop('selected',true);

    //Not to run ajax if first element of list is selected
    if(this.selectedIndex > 0)
    {
      //Select closest sibling and add temporary "loading..." placeholder
      next_location_element = jQuery(this).nextAll('select[name^="search_location_"]').first();
      next_location_element.append('<option>'+inmolink_multilevel_location.loading +'</option>')

      //ADD AJAX REQUEST HERE TO POPULATE
      var parent_location = this.value;
      var child_locations = jQuery(this).nextAll('select[name^="search_location_"]').length;
      var selected_listing_type = jQuery('select[name="search_location_1"]').attr('listing_type');
      var data = {
        'action': 'get_multilevel_location',
        'parent': parent_location,
        'depth' : child_locations==1 ? 0 : 1 ,//depth = 1 if populating final selectbox
        'empty' : typeof(jQuery(this).multiselect) != 'undefined' ? 0 : 1, //show first empty element only if not multiselect
        'listing_type' : selected_listing_type
      };

      //Populate next selectbox sibling
      var ajaxurl = inmolink_multilevel_location.ajaxurl;
      jQuery.post(ajaxurl, data, function(response) {
        jQuery(next_location_element).children('option').remove();
        var new_options = jQuery(response).children('option').clone();
                
        if(data['empty'])
        {
          if(data['parent'])
            jQuery(next_location_element).append('<option value="'+data['parent']+'">'+inmolink_multilevel_location.area+'</option>');
          else
            jQuery(next_location_element).append('<option value="'+data['parent']+'">'+inmolink_multilevel_location.sublocation+'</option>');
        }
                
        jQuery(next_location_element).append(new_options);
        
        if(typeof(jQuery().multiselect) != 'undefined')
          jQuery(next_location_element).multiselect('refresh');
      });
    }else{
      next_location_element = jQuery(this).nextAll('select[name^="search_location_"]').children();
      //alert(next_location_element);
      next_location_element.append('<option value="" selected="selected">'+inmolink_multilevel_location.sublocation+'</option>')

    }
  });

  jQuery('#search_location_2').on('change',function(){
    if(jQuery('#search_location_2').val() == ''){
      if(jQuery('#search_location_1').val() != ''){
        var new_options = jQuery('#search_location_1').find('option:selected').clone();
        jQuery('[name="location[]"]').append(new_options);
        jQuery('[name="location[]"]').children('option').prop('selected',true);
        //console.log(jQuery('#search_location_1').val());
      }
      //console.log(jQuery('#search_location_2').val());
    }
  });
}

/*jQuery(document).ready(function(){
  jQuery('.inmoReset').on('click',function(){

  var status = 'status';
    jQuery.ajax({
      type : "POST",
      url : ajaxScript.ajaxurl,
      data:{action:'GetInstantdResponse',priceToggle:1,status:status},
      success: function(togglePrice) {
        var togglePrice = JSON.parse(togglePrice)
        if(togglePrice){
          jQuery('#list_price_min').children('option').remove();
          jQuery('#list_price_min').append(togglePrice.list_price_min);
          //jQuery('#list_price_min').multiselect('refresh');
          jQuery('#list_price_max').children('option').remove();
          jQuery('#list_price_max').append(togglePrice.list_price_max);
          //jQuery('#list_price_max').multiselect('refresh');
        }
      }
    });

  });
});*/

      
jQuery(document).ready(function(){

  var val =jQuery("#search_location_2 option:first").text();
  var valprop =jQuery(".PropertyType option:first").text();
  var valloc =jQuery("#location option:first").text();
  
   jQuery(".search_location_2")
          .multiselect({
            noneSelectedText: val,
            selectedList:1,
          }) 
          .multiselectfilter();
    jQuery(".PropertyType")
          .multiselect({
            noneSelectedText: valprop,
            selectedList:1,
          })
          .multiselectfilter(); 
  jQuery(".LocationType")
          .multiselect({
            noneSelectedText: valloc,
            selectedList:1,
          })
          .multiselectfilter();

  jQuery('.inmoReset').click(function(e) {
    e.preventDefault();
    jQuery('select[name="bedrooms_min"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="bathrooms_min"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="list_price_min"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="list_price_max"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="listing_type"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="location[]"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="search_location_1"]').find('option:selected').removeAttr("selected");
    // jQuery('select[name="search_location_2[]"]').find('option:selected').removeAttr("selected");
    jQuery('select[name="search_location_1"]').val('').trigger('change');
    jQuery('select[name="type[]"]').find('option:selected').removeAttr("selected");
    jQuery('select').val('');
    jQuery('input[type="text"], input.search_location_field_hidden').val('');
    jQuery('input[type="radio"], input[type="checkbox"]').each(function(){
      jQuery(this).prop("checked", false);
    });
    jQuery('#details').trigger('change');
  });

});

// home page ajax map 
jQuery(document).ready(function(){

  stat = jQuery('#typeList').val();
  ajaxurl = '/wp-admin/admin-ajax.php';
  locations= jQuery('#search_location_1').val();
  var form = jQuery(this);
  form.each(function(e){
    jQuery(this).val(jQuery(this).data('label') + ' (...)' );
  });
  var query =  jQuery( this ).serialize();
  var assignedRoleId = new Array();
  jQuery('#search_location_1 option').each(function(){
    assignedRoleId.push(this.value);
  });

  /*jQuery.ajax({
    type : "POST",
    url : ajaxurl,
    dataType: "html", 
    data:{
      action:'GetMapResponsehome',
      assignedRoleId:assignedRoleId, 
  	  stat:stat,
  	  locations:locations
    },
    success: function(response) {
      //console.log(response);
      jQuery('#ajax-map').html(response); 
    }
  });*/

  // on change function 
  // jQuery(document).on('change','#details',function(){
  jQuery(document).on('change','#details .location_dv_inr input[name="location[]"]',function(){

    ajaxurl = '/wp-admin/admin-ajax.php';
    var form = jQuery("#details"); //this
    form.find('input[type=submit]').each(function(e){
      jQuery(this).val(jQuery(this).data('label') + ' (...)' );
    });
    var value =  jQuery("#details").serialize() ; //this

    jQuery.ajax({
      type : "POST",
      url : ajaxurl,
      dataType: "html",
      data:{
        action:'GetMapResponsehome',
        value:value
      },
      success: function(response) {
        //console.log(response);
        jQuery('#ajax-map').html(response); 
        mapLoad();
      }
    });

  });

});
