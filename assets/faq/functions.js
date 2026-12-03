
jQuery(function(){
  jQuery('.accordion_one .ac_header').click(function(){
    jQuery(this).next('.ac_inner').slideToggle();
    jQuery(this).toggleClass("open");
  });
});