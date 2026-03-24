function openCareerForm() {
    const modal = document.getElementById('careerModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCareerForm() {
    const modal = document.getElementById('careerModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

document.addEventListener("DOMContentLoaded", function() {
    const careerForm = document.getElementById('career-form');
    if (!careerForm) return;

    careerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const formStatus = document.getElementById('career-form-status');
        const submitButton = this.querySelector('button[type="submit"]');
        
        submitButton.disabled = true;
        formStatus.style.display = 'none';

        fetch('process_career_form.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            formStatus.style.display = 'block';
            formStatus.textContent = data.message;
            if (data.success) {
                formStatus.className = 'alert alert-success mt-3';
                this.reset();
                setTimeout(() => {
                    formStatus.style.display = 'none';
                    closeCareerForm();
                }, 3000);
            } else {
                formStatus.className = 'alert alert-danger mt-3';
            }
        })
        .catch(() => {
            formStatus.style.display = 'block';
            formStatus.className = 'alert alert-danger mt-3';
            formStatus.textContent = 'An error occurred. Please try again later.';
        })
        .finally(() => {
            submitButton.disabled = false;
        });
    });

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('careerModal');
        if (event.target === modal) {
            closeCareerForm();
        }
    };
});
