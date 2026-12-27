
function showMessage() {
    alert("Welcome to TechNet Solutions! Explore our IT services.");
}

document.getElementById("contactForm")?.addEventListener("submit", function(e) {

    e.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;

    alert("Thank you " + name +
    "! Your enquiry has been submitted successfully.");

    this.reset();
});

// jQuery document ready
$(document).ready(function() {

    // Highlight navigation on hover
    $("nav a").hover(
        function() {
            $(this).css("color", "yellow");
        },
        function() {
            $(this).css("color", "white");
        }
    );

    // Hide and show service cards
    $(".card").click(function() {
        $(this).find("p").slideToggle();
    });

    // Welcome message
    $("#welcome").hide().fadeIn(1500);

});
