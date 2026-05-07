$(document).ready(function(){

    $(".result").on("click", function(){
        var id  = $(this).attr("data-linkId");
        var url = $(this).attr("href");

        if(!id){
            alert("data-linkId attribute not found");
            return false;
        }

        increaseLinkClicks(id, url);
        return false;
    });

});

function increaseLinkClicks(linkId, url){
    $.post("ajax/updateLinkCount.php", { linkId: linkId })
        .done(function(result){          // ← result must be named here
            if(result != ""){
                alert(result);
                return;
            }
            window.location.href = url;
        })
        .fail(function(){                // ← good practice to handle failure too
            window.location.href = url;  // still redirect even if AJAX fails
        });
}