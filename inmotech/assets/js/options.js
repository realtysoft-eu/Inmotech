/*jQuery(document).ready(function() {
    jQuery('#background_color').wpColorPicker();
    jQuery('#text_color').wpColorPicker();
    jQuery('#button_color').wpColorPicker();
  });*/
jQuery(document).ready(function(){
    var items = 0;
    jQuery("#addDetail").on("click",function(){
      var item = jQuery('table tr').last().find("td:first").text();
      if(item){items= item;}else{items = 0;}
    items++;
     var html = "<tr>"; 
            html += "<td class='item'>" + items + "</td>";
            html += "<input type='hidden' id='series' name='series[]' value="+items+">";
            html += "<td><input type='text' name='lang_slug[]'></td>";
            html += "<td><input type='text' name='title[]'></td>";
            html += "<td><input type='text' name='ref_no[]'></td>";
            html += "<td><input type='text' name='price[]'></td>";
            html += "<td><input type='text' name='location[]'></td>";
            html += "<td><input type='text' name='sublocation[]'></td>";
            html += "<td><input type='text' name='area[]'></td>";
            html += "<td><input type='text' name='country[]'></td>";
            html += "<td><input type='text' name='property_type[]'></td>";
            html += "<td><input type='text' name='bedrooms[]'></td>";
            html += "<td><input type='text' name='bathrooms[]'></td>";
            html += "<td><input type='text' name='plot_size[]'></td>";
            html += "<td><input type='text' name='living_area[]'></td>";
            html += "<td><input type='text' name='terrace[]'></td>";
            html += "<td><input type='submit' id= 'deleteDetail' value='REMOVE'></td>"
        html += "</tr>";
         
        var row = document.getElementById("tbody").insertRow();
        row.innerHTML = html;
        // add List

    });
 
jQuery("#deleteDetail").on("click",function(){
    jQuery(this).parent().parent().remove();
    
});
jQuery("#editDetail").on("click",function(){
    jQuery('#change_content').attr('contenteditable','true');
   });

});
jQuery(document).ready(function(){
    jQuery("#post" ).submit(function() {
      jQuery('#lang').attr("id", "themeset");
    });
    var lists = 0;
  jQuery("#addListing").on("click",function(){
      var list = jQuery('table tr').last().find("td:first").text();
      if(list){lists= list;}else{lists = 0;}
       lists++;
       
     var html = "<tr>";
            html += "<td class='list'>" + lists + "</td>";
            html += "<input type='hidden' id='series' name='series[]' value="+lists+">";
            html += "<td><input type='text' name='lang_slug[]'></td>";
            html += "<td><input type='text' name='read_more_button[]'></td>";
            html += "<td><input type='text' name='properties_qty[]'></td>";
            html += "<td><input type='text' name='detail_page_url[]'></td>";
            html += "<td><input type='text' name='from_list[]'></td>";
            html += "<td><input type='text' name='per_month[]'></td>";
            html += "<td><input type='text' name='per_week[]'></td>";
            html += "<td><input type='submit' id= 'deletelist' value='REMOVE'></td>"
        html += "</tr>";
 
        var row = document.getElementById("tbodyList").insertRow();
        row.innerHTML = html;
    });
    jQuery("#deletelist").on("click",function(){
    
    jQuery(this).parent().parent().remove();
   });
   jQuery("#editlist").on("click",function(){
    jQuery('#change_content').attr('contenteditable','true');
   });

});
jQuery(document).ready(function(){
    var control = 0;
    jQuery("#ThemeSetting").on("click",function(){
      var con = jQuery('table tr').last().find("td:first").text();
		var html = "<tr></tr>";
      if(con){control= con;}else{control = 0;}
    control++;
     html+= "<tr>";
            html += "<td class='control'>" + control + "</td>";
            html += "<input type='hidden' id='series' name='series[]' value="+control+">";
            html += "<td><input type='text' id='lang'  name='lang_slug[]'></td>";
            html += "<td><input type='text' id='button_url'  name='button_url[]'></td>";
            html += "<td><input type='text' id='button_text'  name='button_text[]'></td>";
            html += "<td><input type='text' id='property_sale'  name='property_sale[]'></td>";
            html += "<td><input type='text' id='property_rent'  name='property_rent[]'></td>";
            html += "<td><input type='text' id='holiday_homes'  name='holiday_homes[]'></td>";
            html += "<td><input type='text' id='no_property_sale'  name='no_property_sale[]'></td>";
            html += "<td><input type='text' id='no_property_rent'  name='no_property_rent[]'></td>";
            html += "<td><input type='text' id='no_property_holiday_homes'  name='no_property_holiday_homes[]'></td>";
            html += "<td><input type='submit' id='deleteControl' value='REMOVE'></td>"
        html += "</tr>";
 
        var row = document.getElementById("tbodySetting").insertRow();
        row.innerHTML = html;
        // add List

    });
 
jQuery("#deleteControl").on("click",function(){
jQuery(this).parent().parent().remove();
    
});

});
//-----------------------------
jQuery(document).ready(function(){
    var set = 0;
    jQuery("#addset").on("click",function(){
      var setti = jQuery('table tr').last().find("td:first").text();
      if(setti){set= setti;}else{set = 0;}
    set++;
     var html = "<tr>";
            html += "<td class='set'>" + set + "</td>";
            html += "<input type='hidden' id='series' name='series[]' value="+set+">";
            html += "<td><input type='text' id='lang' required name='lang_slug[]'></td>";
            html += "<td><input type='text' id='properties_qty'  name='properties_qty[]'></td>";
            html += "<td><input type='text' id='properties_filter'  name='properties_filter[]'></td>";
            html += "<td><input type='text' id='property_url'  name='property_url[]'></td>";
            html += "<td><input type='submit' id= 'deleteset' value='REMOVE'></td>"
        html += "</tr>";
 
        var row = document.getElementById("tbodyfootersettings").insertRow();
        row.innerHTML = html;
        // add List

    });
 
jQuery("#deleteset").on("click",function(){
jQuery(this).parent().parent().remove();
});

});
//-----------------------------
jQuery(document).ready(function(){
    var product = 0;
    jQuery("#addSearching").on("click",function(){
      var prod = jQuery('table tr').last().find("td:first").text();
      if(prod){product= prod;}else{product = 0;}
    product++;
     var html = "<tr>";
            html += "<td class='product'>" + product + "</td>";
            html += "<input type='hidden' id='series' name='series[]' value="+product+">";
            html += "<td><input type='text' name='lang_slug[]'></td>";
            html += "<td><input type='text' name='result_page_url[]'></td>";
            html += "<td><input type='text' name='order_button[]'></td>";
            html += "<td><input type='text' name='close_button[]'></td>";
            html += "<td><input type='text' name='more_button[]'></td>";
            html += "<td><input type='text' name='less_button[]'></td>";
            html += "<td><input type='text' name='tab_sale[]'></td>";
            html += "<td><input type='text' name='tab_sale_url[]'></td>";
            html += "<td><input type='text' name='tab_rent[]'></td>";
            html += "<td><input type='text' name='tab_rent_url[]'></td>";
            html += "<td><input type='text' name='tab_holiday[]'></td>";
            html += "<td><input type='text' name='tab_holiday_url[]'></td>";
            html += "<td><input type='text' name='tab_dev[]'></td>";
            html += "<td><input type='text' name='tab_dev_url[]'></td>";
            html += "<td><input type='text' name='order_drop_down[]'></td>";
            html += "<td><input type='text' name='label_status_dropdown[]'></td>";
            html += "<td><input type='text' name='features_heading[]'></td>";
            html += "<td><input type='text' name='advanced_search[]'></td>";
            html += "<td><input type='text' name='map_search[]'></td>";
            html += "<td><input type='text' name='map_search_url[]'></td>";
            html += "<td><input type='text' name='sale_price[]'></td>";
            html += "<td><input type='text' name='rent_price[]'></td>";
            html += "<td><input type='text' name='holiday_price[]'></td>";
            html += "<td><input type='text' name='not_found_message[]'></td>";
            html += "<td><input type='text' name='no_property_url[]'></td>";
            html += "<td><input type='text' name='ref[]'></td>";
            html += "<td><input type='text' name='location[]'></td>";
            html += "<td><input type='text' name='sublocation[]'></td>";
            html += "<td><input type='text' name='property_type[]'></td>";
            html += "<td><input type='text' name='status[]'></td>";
            html += "<td><input type='text' name='bed[]'></td>";
            html += "<td><input type='text' name='bath[]'></td>";
            html += "<td><input type='text' name='price[]'></td>";
            html += "<td><input type='text' name='min_price[]'></td>";
            html += "<td><input type='text' name='max_price[]'></td>";
            html += "<td><input type='text' name='submit[]'></td>";
            html += "<td><input type='text' name='reset[]'></td>";
            html += "<td><input type='text' name='min_build[]'></td>";
            html += "<td><input type='text' name='max_build[]'></td>";
            html += "<td><input type='text' name='min_plot[]'></td>";
            html += "<td><input type='text' name='max_plot[]'></td>";
            html += "<td><input type='text' name='min_terrace[]'></td>";
            html += "<td><input type='text' name='max_terrace[]'></td>";
            html += "<td><input type='text' name='build_size_value[]'></td>";
            html += "<td><input type='text' name='plot_size_value[]'></td>";
            html += "<td><input type='text' name='terrace_size_value[]'></td>";
            html += "<td><input type='submit' id= 'deleteesearch' value='REMOVE'></td>"
            html += "</tr>";
            
            
 
        var row = document.getElementById("tbodySearch").insertRow();
        row.innerHTML = html;
        // add List
    });
      
 
jQuery("#deleteesearch").on("click",function(){   
    jQuery(this).parent().parent().remove();
    // first parentElement will be td and second will be tr.
});

});

jQuery("#editsearch").click(function(e) {
    e.preventDefault();
    var id =  jQuery('#editsearch').attr( "data-id" );
    var lang_slug = jQuery('#lang_slug').val();
    
  alert(lang_slug);
  jQuery.ajax({
    type : "POST",
    url : ajaxoption.ajaxurl,
    dataType: "json",
    data:{
        action:'EditSearchForm',
        get_args:q,
    },
    success: function(data) {
        
    }
  });
});
