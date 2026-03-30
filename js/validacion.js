document.getElementById('formComentario').addEventListener('submit', function(e) {
    var nombre = document.getElementById('nombre').value.trim();
    var comentario = document.getElementById('comentario').value.trim();

    if (nombre == '' || comentario == '') {
        e.preventDefault();
        alert('Por favor complete todos los campos.');
    }
});
