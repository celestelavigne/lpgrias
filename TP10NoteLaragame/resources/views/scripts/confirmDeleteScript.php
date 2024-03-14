<script type="text/javascript">
    document.querySelectorAll('.remove-file-submit').forEach(function(button) {
        button.addEventListener('click', function(event) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer ce fichier?')) {
                event.preventDefault(); // Empêcher la soumission du formulaire si l'utilisateur annule
            } else {
                event.submit(); // On lance la soumission du formulaire
            }
        });
    });
</script>