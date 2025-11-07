document.addEventListener('DOMContentLoaded', function() {
    setInterval(function() {
        fetch('/refresh-csrf', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.token) {
                document.querySelectorAll('input[name="_token"]').forEach(input => {
                    input.value = data.token;
                });

                const metaCsrf = document.querySelector('meta[name="csrf-token"]');
                if (metaCsrf) {
                    metaCsrf.setAttribute('content', data.token);
                }
            }
        })
        .catch(error => {
            console.log('No se pudo refrescar el token CSRF');
        });
    }, 600000);

    // Si el POST de logout falla por sesión expirada, usar GET como fallback
    document.querySelectorAll('form[action*="logout"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response;
                }
                throw new Error('POST failed');
            })
            .then(() => {
                const isAdmin = window.location.pathname.includes('/admin');
                window.location.href = isAdmin ? '/admin/login' : '/';
            })
            .catch(() => {
                window.location.href = '/logout';
            });
        });
    });

    window.addEventListener('error', function(e) {
        if (e.message && e.message.includes('419')) {
            const isAdmin = window.location.pathname.includes('/admin');
            window.location.href = isAdmin ? '/admin/login' : '/login';
        }
    });
});
