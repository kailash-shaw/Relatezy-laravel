// code for slide menu

$(document).ready(function () {
    $('.menuBtn').click(function () {
        $('.slideMenu').toggleClass('active');
    })
    $('.closeBtn').click(function () {
        $('.slideMenu').removeClass('active');
    })
    $('.slideMenu ul li').click(function () {
        $('.slideMenu').removeClass('active');
    });
});

//code for datepicker

$('.select-date').datepicker({
    language: {
        days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        daysShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        daysMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
        months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        today: 'Today',
        clear: 'Clear',
        dateFormat: 'mm/dd/yyyy',
        firstDay: 0
    },
    onSelect: function (dateText, inst) {
        var date = $('.select-date').val();
        $("#meeting_form").submit();
        // var time = $('#time').val();
        // alert('on select triggered');
        // alert(date);

    }

});

// Code for Read More

  $(".show-more").click(function () {
        if($(".text").hasClass("show-more-height")) {
            $(this).text("Read Less");
        } else {
            $(this).text("Read More");
        }

        $(".text").toggleClass("show-more-height");
    });
 