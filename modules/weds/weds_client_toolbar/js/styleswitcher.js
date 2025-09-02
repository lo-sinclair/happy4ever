jQuery(document).ready(function() {
    jQuery('.toolsbutton').click(function() {
      	jQuery('.toolsswitcher').toggleClass( "ackapa", 1000 );
  		return false;
    });

    jQuery('.sharebutton').click(function() {
      	jQuery('.shareswitcher').toggleClass( "ackapa", 1000 );
  		return false;
    });

});