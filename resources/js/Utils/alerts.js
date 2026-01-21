import Swal from 'sweetalert2';

// 1. Success Notification (Centered)
export const showSuccess = (message) => {
    return Swal.fire({
        title: 'Success!',
        text: message,
        icon: 'success',
        confirmButtonColor: '#4F46E5', // Indigo-600
        confirmButtonText: 'OK',
        timer: 3000,
        timerProgressBar: true
    });
};

// 2. Error Notification
export const showError = (message = 'Something went wrong') => {
    return Swal.fire({
        title: 'Error!',
        text: message,
        icon: 'error',
        confirmButtonColor: '#EF4444', // Red-500
        confirmButtonText: 'Close'
    });
};

// 3. Confirmation Dialog (Returns a Promise)
export const confirmDelete = async () => {
    const result = await Swal.fire({
        title: 'Are you sure you want to delete?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4F46E5', // Indigo-600
        cancelButtonColor: '#EF4444', // Red-500
        confirmButtonText: 'Yes, delete it!'
    });

    return result.isConfirmed; // Returns true if clicked "Yes", false otherwise
};

// 3. Confirmation Dialog (Returns a Promise)
export const confirmUpdate = async () => {
    const result = await Swal.fire({
        title: 'Are you sure you want to update?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4F46E5', // Indigo-600
        cancelButtonColor: '#EF4444', // Red-500
        confirmButtonText: 'Yes, update it!'
    });

    return result.isConfirmed; // Returns true if clicked "Yes", false otherwise
};
