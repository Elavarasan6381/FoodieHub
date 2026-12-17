// Order button functionality

let buttons = document.querySelectorAll(".order-btn");

buttons.forEach(function(button) {

    button.addEventListener("click", function() {

        alert("Thank you! Your food selection is received.");

    });

});