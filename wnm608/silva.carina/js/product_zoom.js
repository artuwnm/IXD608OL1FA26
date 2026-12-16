document.addEventListener("DOMContentLoaded", function () {

    const container = document.querySelector(".images-main");

    if (!container) return;

    const image = container.querySelector("img");

    if (!image) return;

    container.addEventListener("mousemove", function (e) {

        const rect = container.getBoundingClientRect();

        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;

        image.style.transformOrigin = `${x}% ${y}%`;

    });

});