var timer;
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

    var grid = $(".imageResults");

    grid.on("layoutComplete", function(){
        $(".gridItem img").css("visibility", "visible");
    });

    grid.masonry({
        itemSelector: ".gridItem",
        columnWidth: 200,
        gutter: 5,
        isInitLayout: false,
    });


    grid.masonry(); // ✅ trigger initial layout

    Fancybox.bind("[data-fancybox]", {
        caption: function (fancybox, slide) {
            var caption = slide.triggerEl.dataset.caption || "";
            var siteUrl = slide.triggerEl.dataset.siteurl || "";
            var imageUrl = slide.src;

            return (
                (caption.length ? caption + "<br />" : "") +
                '<a href="' + imageUrl + '" target="_blank">View image</a><br>' +
                '<a href="' + siteUrl + '" target="_blank">Visit page</a>'
            );
        },
        on: {
            done: function (fancybox, slide) {
                increaseImageClicks(slide.src);
            },
        },
    });

});

function loadImage(src, className){
    var image = $("<img>");

    image.on("load", function(){
        $("." + className + " a").append(image);

        clearTimeout(timer);
        timer = setTimeout(function(){
            $(".imageResults").masonry();
        }, 500);
    });

    image.on("error", function(){
        $("." + className).remove();
        $.post("ajax/setBroken.php", {src: src});
    });

    image.attr("src", src);
}

function increaseLinkClicks(linkId, url){
    $.post("ajax/updateLinkCount.php", { linkId: linkId })
        .done(function(result){
            if(result != ""){
                alert(result);
                return;
            }
            window.location.href = url;
        })
        .fail(function(){
            window.location.href = url;
        });
}
function increaseImageClicks(imageUrl){
    $.post("ajax/updateImageCount.php", { imageUrl: imageUrl })
        .done(function(result){
            if(result != ""){
                alert(result);
                return;
            }

        })

}