import Swal from "sweetalert2";

/**
 * Display a success message using SweetAlert2.
 * @param {string} message - The success message to display.
 */
export const showSuccessAlert = (message) => {
    Swal.fire({
        icon: "success",
        title: "Success",
        text: message,
        timer: 2000, // Automatically closes after 2 seconds
        showConfirmButton: false,
    });
};

/**
 * Display an error message using SweetAlert2.
 * @param {string} message - The error message to display.
 */
export const showErrorAlert = (message) => {
    Swal.fire({
        icon: "error",
        title: "Error",
        text: message,
        showConfirmButton: true,
    });
};

/**
 * Display a confirmation dialog with "Yes" and "No" options.
 * @param {string} message - The confirmation message to display.
 * @returns {Promise<boolean>} - Resolves to true if "Yes" is clicked, false otherwise.
 */
export const showConfirmationAlert = async (message) => {
    const result = await Swal.fire({
        icon: "question",
        title: "Are you sure?",
        text: message,
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        reverseButtons: true,
        customClass: {
            confirmButton: "custom-confirm-button",
        },
    });

    return result.isConfirmed;
};

/**
 * Display a validation message in the top-right corner of the screen.
 * @param {string} message - The validation message to display.
 */
export const showValidationAlert = (message) => {
    Swal.fire({
        icon: "info",
        title: "Validation",
        text: message,
        position: "top-end",  // Position the alert at the top-right corner
        timer: 3000,          // Automatically closes after 3 seconds
        showConfirmButton: false,
        toast: true,          // Makes the alert into a toast
        timerProgressBar: true, // Shows a progress bar
        didOpen: (toast) => {
            toast.addEventListener("mouseenter", Swal.stopTimer);
            toast.addEventListener("mouseleave", Swal.resumeTimer);
        },
    });
};

// Add this style to your global CSS file or <style> section
const style = document.createElement("style");
style.textContent = `
    .custom-confirm-button {
        background-color: #F57A22 !important;
        color: white !important;
        border: none !important;
    }
`;
document.head.appendChild(style);
