
$(document).ready(function() {

    $("#requestForm").submit(function(e) {

        let phone = $("#phone").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            e.preventDefault();
            return;
        }

        alert("Form validation successful!");
    });

});
