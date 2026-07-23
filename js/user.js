function openModal() {
        document.getElementById("userModal").style.display = "flex";
    }

    function closeModal() {
        document.getElementById("userModal").style.display = "none";
    }

    // Cierra el modal si el usuario hace clic fuera del contenido
    window.onclick = function(event) {
        var modal = document.getElementById("userModal");
        if (event.target === modal) {
            modal.style.display = "none";
        }
    }
