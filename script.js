$(document).ready(function() {
    var isExecuted = false;
    
    function Get() {
        if (isExecuted) return;
        isExecuted = true;
        
        var arr = { key1: 'val1', key2: 'val2', key3: 'val3' };
        
        $.ajax({
            url: 'get.php',
            type: 'POST',
            data: {
                get: '1',
                arr: arr
            },
            dataType: 'json',
            success: function(response) {
                if (response.imgs && response.imgs.length > 0) {
                    response.imgs.forEach(function(imgSrc) {
                        var item = $('<div class="item"><div class="div"><img src="' + imgSrc + '"></div></div>');
                        $('#content .grid').append(item);
                    });
                }
            },
            error: function() {
                alert('Error loading images');
            }
        });
    }
    
    $('#pushMe').on('click', function() {
        Get();
    });
});

function Example() {
    $("#content .example").html("JQuery is work!");
}
