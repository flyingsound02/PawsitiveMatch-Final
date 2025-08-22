document.addEventListener('DOMContentLoaded', function() {
    const termsErrorDiv = document.querySelector('.bg-red-100.text-red-700.p-4.rounded.mb-4');

    if (termsErrorDiv && termsErrorDiv.innerHTML.includes("You must agree to the Terms of Service to register.")) {
        setTimeout(() => {
            if (termsErrorDiv) { 
                termsErrorDiv.style.transition = 'opacity 0.5s ease-out';
                termsErrorDiv.style.opacity = '0';
                setTimeout(() => {
                    if (termsErrorDiv) termsErrorDiv.remove();
                }, 500); 
            }
        }, 5000); 
    }


    const systemMessages = document.querySelectorAll(
        '.bg-blue-100.text-blue-700.p-4.rounded.mb-4, '+
        '.bg-green-100.text-green-700.p-4.rounded.mb-4, '+
        '.bg-red-100.text-red-700.p-4.rounded.mb-4'
    );

    systemMessages.forEach(msg => {

        if (msg === termsErrorDiv && msg.innerHTML.includes("You must agree to the Terms of Service to register.")){
            return;
        }

        setTimeout(() => {
            if (msg) {
                msg.style.transition = 'opacity 0.5s ease-out';
                msg.style.opacity = '0';
                setTimeout(() => {
                    if (msg) msg.remove();
                }, 500); 
            }
        }, 5000); 
    });
});
