document.addEventListener('DOMContentLoaded', function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(a) {
        setTimeout(function() { a.style.opacity = '0'; setTimeout(function() { a.remove(); }, 300); }, 5000);
    });
});
