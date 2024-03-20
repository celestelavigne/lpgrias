<script type="text/javascript">
    // Récupérer tous les éléments span avec la classe spandate
    var spans = document.querySelectorAll("span.spanDate");

    // Obtenir l'année actuelle
    var anneeActuelle = (new Date()).getFullYear();

    // Parcourir tous les éléments span et leur attribuer le texte de l'année actuelle
    spans.forEach(function(span) {
        span.textContent = anneeActuelle;
    });
</script>