import Swal from 'sweetalert2';

window.Swal = Swal;

window.showToast = (icon, title) => {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title,
        showConfirmButton: false,
        timer: 3200,
        timerProgressBar: true,
    });
};

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    const confirmMessage = form.dataset.confirm;
    if (!confirmMessage || form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    Swal.fire({
        title: form.dataset.confirmTitle || 'Konfirmasi',
        text: confirmMessage,
        icon: form.dataset.confirmIcon || 'warning',
        showCancelButton: true,
        confirmButtonColor: form.dataset.confirmColor || '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: form.dataset.confirmButton || 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.submit();
        }
    });
});
