// Script para QS
document.addEventListener("DOMContentLoaded", function() {
    const toggleButton = document.getElementById("toggle-button");
    const collapseElements = document.querySelectorAll(".multi-collapse");

    function updateToggleButtonText() {
        let isAnyCardVisible = false;
        collapseElements.forEach((element) => {
            if (element.classList.contains("show")) {
                isAnyCardVisible = true;
            }
        });

        if (isAnyCardVisible) {
            toggleButton.innerHTML = "Ocultar";
        } else {
            toggleButton.innerHTML = "Mostrar";
        }
    }

    toggleButton.addEventListener("click", function() {
        setTimeout(updateToggleButtonText, 300);
    });

    collapseElements.forEach((element) => {
        element.addEventListener("hidden.bs.collapse", function() {
            updateToggleButtonText();
        });
        element.addEventListener("shown.bs.collapse", function() {
            updateToggleButtonText();
        });
    });
});
