
function validar()
    {
        const email = document.getElementById("fname").value.trim();
        const password = document.getElementById("frmclave").value;

        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const regexPassword = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

        if (!regexEmail.test(email)) {
            Swal.fire({
                icon: 'error',
                title: 'Correo inválido',
                text: 'Ingresa un email válido (ej: usuario@dominio.com)',
                confirmButtonColor: '#d33'
            });
            return false;
        }

        if (!regexPassword.test(password)) {
            Swal.fire({
                icon: 'warning',
                title: 'Contraseña insegura',
                html: `
                    Debe contener:<br>
                    • Mínimo 8 caracteres<br>
                    • Mayúsculas y minúsculas<br>
                    • Un número<br>
                    • Un símbolo
                `,
                confirmButtonColor: '#f39c12'
            });
            return false;
        }

        Swal.fire({
            icon: 'success',
            title: 'Todo correcto 🎉',
            text: 'Formulario validado correctamente',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formulario").submit();
            }
        });
        
    }

    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.createElement('div');
        overlay.className = 'image-modal-overlay';
        overlay.innerHTML = `
            <div class="image-modal-inner">
                <button type="button" class="image-modal-close">Cerrar</button>
                <img class="image-modal-display" src="" alt="Imagen ampliada">
            </div>
        `;
        document.body.appendChild(overlay);

        const overlayImage = overlay.querySelector('.image-modal-display');
        const closeButton = overlay.querySelector('.image-modal-close');

        function openImageModal(src, alt) {
            overlayImage.src = src;
            overlayImage.alt = alt || 'Imagen ampliada';
            overlay.classList.add('active');
        }

        function closeImageModal() {
            overlay.classList.remove('active');
            overlayImage.src = '';
        }

        closeButton.addEventListener('click', closeImageModal);
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeImageModal();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && overlay.classList.contains('active')) {
                closeImageModal();
            }
        });

        document.querySelectorAll('img:not(.image-modal-display)').forEach(function (img) {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function () {
                openImageModal(img.src, img.alt);
            });
        });
    });
