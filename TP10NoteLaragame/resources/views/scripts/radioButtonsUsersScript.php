<script type="text/javascript">
    // Récupérez tous les radio boutons
    var radios = document.querySelectorAll('input[type=radio].typeusers');

    // Ajoutez un écouteur d'événement à chaque radio bouton
    radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            // Désélectionner tous les autres radio boutons
            radios.forEach(function(otherRadio){
                if (otherRadio !== radio){
                    otherRadio.checked = false;
                }
            });

            // Récupérez la valeur du radio bouton sélectionné
            var selectedValue = this.value;
            
            // Affichez le div correspondant à la valeur sélectionnée et masquez les autres divs
            var divs = document.querySelectorAll('div.users');
            divs.forEach(function(div) {
                if (div.id === selectedValue) {
                    div.style.display = 'flex';
                } else {
                    div.style.display = 'none';
                }
            });
        });
    });
</script>