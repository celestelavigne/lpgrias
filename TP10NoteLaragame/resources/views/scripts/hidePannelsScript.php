<script type="text/javascript">
    document.querySelectorAll(".hidePannelButton").forEach(function(button) {
        button.addEventListener("click", function() {
            var contenu = this.nextElementSibling;
            if (contenu.style.display === "none" || contenu.style.display === "") {
                contenu.style.display = "block";
            } else {
                contenu.style.display = "none";
            }
        });
    });
</script>