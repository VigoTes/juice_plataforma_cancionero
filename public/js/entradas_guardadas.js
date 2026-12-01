document.addEventListener('DOMContentLoaded', function() {
    const bookmarkBtns = document.querySelectorAll('.btn-bookmark');

    bookmarkBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const codEntrada = this.getAttribute('data-id');
            const icon = this;

            // Check if user is logged in using a meta tag or just handle 401
            fetch('/perfil/guardar-recurso', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    codEntrada: codEntrada
                })
            })
            .then(response => {
                if (response.status === 401) {
                    window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
                    return;
                }
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    if (data.is_guardado) {
                        icon.classList.remove('fa-regular');
                        icon.classList.add('fa-solid');
                    } else {
                        icon.classList.remove('fa-solid');
                        icon.classList.add('fa-regular');
                    }
                }
            })
            .catch(error => {
                console.error('Error in bookmark request:', error);
            });
        });
    });
});
