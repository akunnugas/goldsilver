$('[data-toggle="tab"]').on('click', function(){
    if(!$(this).hasClass('active') && !$(this).hasClass('disabled')){
        $(this).parent().children().not($(this)).removeClass("active");
    
        var content = $(this).attr("data-target");
        
        $(content).closest('.tab-content').find('.tab-pane').each(function () {
            $(this).removeClass('active');
        });
        $(content).addClass('active');
        $(this).toggleClass('active')
    }
})

$(document).ready(function() {
    $('[data-toggle="tab"]').each(function () {
        var content = $(this).attr("data-target");
        if($(this).hasClass('active')) {
            $(content).addClass('active');
        } else {
            $(content).removeClass('active');
        }
    });
})