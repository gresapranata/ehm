var refreshTime = 180000; // every 3 minutes in milliseconds
window.setInterval( function() {
    $.ajax({
        cache: false,
        type: "GET",
        url: "../refreshSession.php",
        success: function(data) {
        }
    });
}, refreshTime );