<script type="text/javascript">
    document.querySelectorAll(".hidePannelButton").forEach(function(button) {
        button.addEventListener("click", function() {
            // On change l'image du bouton
            var icone = this.querySelector(".open-pannel-icon");
            var srcActuel = icone.getAttribute("src");
            if (srcActuel === "../image/ic_plus.png"){
                icone.setAttribute("src", "../image/ic_minus.png");
            } else if (srcActuel === "../image/ic_minus.png"){
                icone.setAttribute("src", "../image/ic_plus.png");
            }

            // On fait apparaître / disparaître les pannels sous les boutons
            var contenu = this.nextElementSibling;
            if (contenu.style.display === "none" || contenu.style.display === "") {
                contenu.style.display = "block";
            } else {
                contenu.style.display = "none";
            }
        });
    });
</script>