<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Écouteur d'événements pour les changements de sélection des boutons radio
        var radios = document.querySelectorAll('.radio');
        radios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                var formData = new FormData(document.getElementById('formTypeUsers'));
                envoyerRequete(formData);
            });
        });

        // Fonction pour envoyer une requête AJAX
        function envoyerRequete(formData) {
            axios.post('{{ route("refreshusers") }}', formData)
            .then(function(response) {
                document.getElementById("resultat").innerHTML = response.data;
            })
            .catch(function(error) {
                console.error('Une erreur est survenue :', error);
            });
        }
    });
</script>