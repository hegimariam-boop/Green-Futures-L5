// Find the donation form
const form = document.querySelector('form[data-donation]');

if (form) {

    // Get the feedback message and submit button
    const message =
        document.getElementById('donation-feedback');

    const button =
        form.querySelector('button[type="submit"]');

    // Listen for donation submission
    form.addEventListener('submit', async (event) => {

        event.preventDefault();

        // Prevent repeated clicks
        if (button.disabled) {
            return;
        }

        button.disabled = true;

        message.textContent = 'Saving...';

        try {

            // Send the form information to PHP
            const response = await fetch(form.action, {

                method: 'POST',

                body: new FormData(form)

            });

            // Read the JSON response
            const result = await response.json();

            // Display the server message
            message.textContent = result.message;

            // Prevent duplicate donation records
            if (response.ok || response.status === 409) {

                message.textContent +=
                    ' Reload this page to start another donation.';

                return;

            }

        } catch (error) {

            // Handle communication errors
            message.textContent =
                'Could not confirm the result. Retry on this page.';

        }

        // Allow another attempt after an error
        button.disabled = false;

    });

}