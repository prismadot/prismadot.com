function openProjectForm() {
    document.getElementById('projectModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeProjectForm() {
    document.getElementById('projectModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

document.addEventListener("DOMContentLoaded", function() {
    const projectForm = document.getElementById('project-form');
    if (!projectForm) return;

    projectForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const formStatus = document.getElementById('project-form-status');
        const submitButton = this.querySelector('button[type="submit"]');
        
        submitButton.disabled = true;
        formStatus.style.display = 'none';

        fetch('process_project_form.php', {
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
                    closeProjectForm();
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
        if (event.target == document.getElementById('projectModal')) {
            closeProjectForm();
        }
    };
});
