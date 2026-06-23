document.addEventListener("DOMContentLoaded", () => {
    // 1. Crear el Lightbox con dos botones independientes
    const lightbox = document.createElement("div");
    lightbox.className = "lightbox";
    lightbox.innerHTML = `
        <span class="lightbox-close" title="Cerrar">&times;</span>
        <span class="lightbox-save" title="Guardar cambios permanentemente">&#128190;</span>
        <span class="lightbox-rotate" title="Rotar visualmente">&#10227;</span>
        <img src="">
    `;
    document.body.appendChild(lightbox);

    const lightboxImage = lightbox.querySelector("img");
    const rotateBtn = lightbox.querySelector(".lightbox-rotate");
    const saveBtn = lightbox.querySelector(".lightbox-save");
    
    // Variables de estado locales
    let currentRotation = 0;

    document.querySelectorAll(".gallery a").forEach(link => {
        link.addEventListener("click", event => {
            event.preventDefault();
            const internalImg = link.querySelector("img");
            if (internalImg) {
                currentRotation = 0; // Reiniciar rotación al abrir nueva foto
                lightboxImage.style.transform = "scale(1) rotate(0deg)";
                lightboxImage.src = internalImg.src + "&full=1"; 
                lightbox.classList.add("active");
            }
        });
    });

    // 🔄 SOLUCIÓN 1: El botón de rotar SOLO rota en pantalla de forma instantánea
    rotateBtn.addEventListener("click", event => {
        event.stopPropagation(); 
        currentRotation = (currentRotation + 90) % 360;
        lightboxImage.style.transform = `rotate(${currentRotation}deg)`;
    });

    // 💾 SOLUCIÓN 1: El botón de guardar es el ÚNICO que pide contraseña
    saveBtn.addEventListener("click", event => {
        event.stopPropagation();

        if (currentRotation === 0) {
            alert("La imagen no ha sido rotada. No hay cambios que guardar.");
            return;
        }

        const password = prompt("Introduce la contraseña para GUARDAR de forma permanente la rotación en el servidor:");
        if (!password) return;

        const urlParams = new URLSearchParams(lightboxImage.src.split('?')[1]);
        const imageId = urlParams.get('id');

        if (!imageId) {
            alert("Error: No se pudo identificar el ID de la imagen.");
            return;
        }

        saveBtn.style.opacity = "0.5";
        saveBtn.style.pointerEvents = "none";

        // Enviamos los grados actuales (90, 180 o 270) para que PHP sepa cuánto girar el archivo
        fetch("rotate_image.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${imageId}&password=${encodeURIComponent(password)}&degrees=${currentRotation}`
        })
        .then(response => response.json())
        .then(data => {
            saveBtn.style.opacity = "1";
            saveBtn.style.pointerEvents = "auto";

            if (data.success) {
                alert("¡Imagen guardada con éxito en el servidor!");
                // Forzamos la recarga de las imágenes añadiendo un timestamp anti-caché
                const cleanSrc = lightboxImage.src.split('&t=')[0];
                lightboxImage.src = cleanSrc + '&t=' + Date.now();
                
                // Opcional: Reiniciamos la transformación CSS porque el archivo ya está rotado físicamente
                currentRotation = 0;
                lightboxImage.style.transform = "scale(1) rotate(0deg)";
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => {
            saveBtn.style.opacity = "1";
            saveBtn.style.pointerEvents = "auto";
            alert("Error de red al conectar con el servidor.");
        });
    });

    lightbox.addEventListener("click", () => {
        lightbox.classList.remove("active");
        lightboxImage.src = "";
        currentRotation = 0;
    });
});