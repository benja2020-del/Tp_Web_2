// Navigation scroll effect
window.onscroll = function() {
    const nav = document.querySelector('.custom-navbar');
    if (nav) {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    }
};

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Auto-hide alerts after 5 seconds
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
});

// Payment form validation
function validatePaymentForm() {
    const studentEmail = document.querySelector('input[name="student_email"]');
    if (studentEmail && !studentEmail.value.includes('@')) {
        alert('Veuillez entrer un email valide');
        return false;
    }
    return true;
}

// Téléchargement PDF (via html2pdf optionnel)
if (typeof html2pdf !== 'undefined') {
    document.getElementById('downloadPdf')?.addEventListener('click', function() {
        const element = document.getElementById('receipt');
        html2pdf().from(element).save();
    });
}