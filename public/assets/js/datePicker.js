$(function() {
    $(".from").daterangepicker({
            parentEl: $(".selector"),
            drops: "auto",
            autoApply: true,
            minDate: new Date()
        },
        function(start, end, label) {}
    );
    $(".from").on("apply.daterangepicker", function(ev, picker) {
        //do something, like clearing an input
        $(".from").val(picker.startDate.format("DD-MM-YYYY"));
        $(".to").val(picker.endDate.format("DD-MM-YYYY"));
    });
    $(".from").on("show.daterangepicker", function(ev, picker) {
        $('input[name="daterange "]').val("");
    });
});

$(document).ready(function() {
    $(".from ").val(moment().format("DD-MM-YYYY"));
    $(".to ").val(moment().add(5, "day").format("DD-MM -YYYY"));
});