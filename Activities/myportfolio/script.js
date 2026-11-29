function viewProject(projectName) {

    alert(
        projectName +
        " is currently available in my portfolio."
    );

}

const navLinks = document.querySelectorAll("nav a");

navLinks.forEach(function(link) {

    link.addEventListener("click", function() {

        navLinks.forEach(function(item) {
            item.classList.remove("active");
        });

        this.classList.add("active");

    });

});

window.addEventListener("load", function() {

    console.log(
        "Welcome to Abdulrahim B. Mindo's Portfolio!"
    );

});