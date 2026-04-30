// [START] App js
$(document).ready(() => {
    // #btn-close click add class backdrop in parent offcanvas
    $('#btn-close').click(() => {
        alert('ok');

        $('.offcanvas').parent().addClass('backdrop');
    });
});