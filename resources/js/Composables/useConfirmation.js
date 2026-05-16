import Swal from 'sweetalert2';

export function useConfirmation() {
    const confirmAction = (options = {}) => {
        const defaultOptions = {
            title: 'Apakah Anda yakin?',
            text: "Tindakan ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, lakukan!',
            cancelButtonText: 'Batal',
            background: '#1f2937',
            color: '#ffffff'
        };

        const mergedOptions = { ...defaultOptions, ...options };

        return Swal.fire(mergedOptions);
    };

    const successAlert = (title = 'Berhasil!', text = 'Tindakan telah berhasil dilakukan.') => {
        return Swal.fire({
            title,
            text,
            icon: 'success',
            background: '#1f2937',
            color: '#ffffff'
        });
    };

    const errorAlert = (title = 'Gagal!', text = 'Terjadi kesalahan saat melakukan tindakan.') => {
        return Swal.fire({
            title,
            text,
            icon: 'error',
            background: '#1f2937',
            color: '#ffffff'
        });
    };

    return {
        confirmAction,
        successAlert,
        errorAlert
    };
}
