document.addEventListener(
    "DOMContentLoaded",
    () => {

        const lightbox =
            document.createElement("div");

        lightbox.className =
            "lightbox";

        lightbox.innerHTML = `
            <span class="lightbox-close">
                &times;
            </span>
            <img src="">
        `;

        document.body.appendChild(
            lightbox
        );

        const lightboxImage =
            lightbox.querySelector(
                "img"
            );

        document
        .querySelectorAll(
            ".gallery a"
        )
        .forEach(link => {

            link.addEventListener(
                "click",
                event => {

                    event.preventDefault();

                    lightboxImage.src =
                        link.href;

                    lightbox.classList.add(
                        "active"
                    );

                }
            );

        });

        lightbox.addEventListener(
            "click",
            () => {

                lightbox.classList.remove(
                    "active"
                );

                lightboxImage.src = "";
            }
        );

    }
);