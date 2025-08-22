document.addEventListener('DOMContentLoaded', () => {
    const applyButtons = document.querySelectorAll('.role-button');
    const allModals = document.querySelectorAll('.modal'); // Get all modals

    applyButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const role = button.dataset.role;
            if (role) {
                // Construct modal ID from role: e.g., "Dog Walker" -> "dog-walker-modal"
                const modalId = role.toLowerCase().replace(/ /g, '-') + '-modal';
                const targetModal = document.getElementById(modalId);

                if (targetModal) {
                    // Pre-fill the role in the modal's specific input field
                    // The input field's ID is now like 'volunteer-role-dog-walker-modal'
                    const roleInput = targetModal.querySelector('#volunteer-role-' + modalId);
                    if (roleInput) {
                        roleInput.value = role;
                    }
                    targetModal.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                } else {
                    console.error('Modal not found for role:', role);
                }
            } else {
                console.error('Role not defined for button:', button);
            }
        });
    });

    allModals.forEach(modal => {
        // Close button inside each modal
        const closeModalButton = modal.querySelector('.close-button');
        if (closeModalButton) {
            closeModalButton.addEventListener('click', () => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            });
        }

        // Form submission for each modal
        const volunteerForm = modal.querySelector('form'); // Assumes one form per modal
        if (volunteerForm) {
            volunteerForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const formData = new FormData(volunteerForm);
                const data = {};
                formData.forEach((value, key) => {
                    data[key] = value;
                });
                console.log('Volunteer application submitted:', data);
                // Here you would typically send the data to a server

                alert(`Thank you for applying for the role of ${data['volunteer-role']}! We will be in touch.`);

                modal.style.display = 'none';
                document.body.style.overflow = '';

                // Clear form fields after submission, except the readonly role
                const nameInput = volunteerForm.querySelector('[name="volunteer-name"]');
                const emailInput = volunteerForm.querySelector('[name="volunteer-email"]');
                const skillsInput = volunteerForm.querySelector('[name="volunteer-skills"]');
                const availabilityInput = volunteerForm.querySelector('[name="volunteer-availability"]');

                if (nameInput) nameInput.value = '';
                if (emailInput) emailInput.value = '';
                if (skillsInput) skillsInput.value = '';
                if (availabilityInput) availabilityInput.value = '';
            });
        }
    });

    // Window click listener to close modals
    window.addEventListener('click', (event) => {
        allModals.forEach(modal => {
            if (event.target === modal) { // If click is on the modal backdrop
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        });
    });
});
