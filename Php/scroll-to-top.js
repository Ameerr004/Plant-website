// scroll-to-top.js

document.addEventListener("DOMContentLoaded", function () {
    var scrollToTopButton = document.createElement("button");
    scrollToTopButton.id = "scrollToTopButton";
    scrollToTopButton.innerHTML = "Go Up";
    scrollToTopButton.style.display = "none";
    scrollToTopButton.style.position = "fixed";
    scrollToTopButton.style.bottom = "20px";
    scrollToTopButton.style.right = "20px";
    scrollToTopButton.style.padding = "10px";
    scrollToTopButton.style.backgroundColor = "#004d40";
    scrollToTopButton.style.color = "#ffffff";
    scrollToTopButton.style.border = "none";
    scrollToTopButton.style.borderRadius = "5px";
    scrollToTopButton.style.cursor = "pointer";

    scrollToTopButton.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });

    window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
            scrollToTopButton.style.display = "block";
        } else {
            scrollToTopButton.style.display = "none";
        }
    });

    document.body.appendChild(scrollToTopButton);
});
