$('.alert').each(function() {
    if (!$(this).hasClass('alert--no-close')) {
        $(this).append("<span class='icon icon-x-mark-mini' data-dismiss='alert'></span>");
    }
});

$('[data-dismiss="alert"]').on('click', function() {
    var parent = $(this).closest('.alert');
    parent.remove();
});
