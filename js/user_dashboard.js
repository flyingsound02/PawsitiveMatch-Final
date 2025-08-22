document.addEventListener('DOMContentLoaded', function () {
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    const contentSections = {
        'update-profile': document.getElementById('profile-content'), // Using the original anchor href value as key
        'view-applications': document.getElementById('applications-content'), // Using the original anchor href value as key
        'view-volunteer-applications': document.getElementById('volunteer-applications-content')
    };
    const defaultActiveSectionKey = 'update-profile'; 

    // Function to switch tabs
    function switchTab(event) {
        event.preventDefault(); 

        const clickedLink = event.currentTarget;
        const targetId = clickedLink.getAttribute('href').substring(1);

        // Hide all content sections
        Object.values(contentSections).forEach(section => {
            if (section) section.style.display = 'none';
        });

        // Show the target content section
        if (contentSections[targetId]) {
            contentSections[targetId].style.display = 'block';
        }

        // Update active link styling
        sidebarLinks.forEach(link => {
            // Parent div of the link is what has the bg color
            link.parentElement.classList.remove('bg-gray-100', 'rounded-md');
        });
        clickedLink.parentElement.classList.add('bg-gray-100', 'rounded-md');
    }

    // Attach event listeners to sidebar links
    sidebarLinks.forEach(link => {
        link.addEventListener('click', switchTab);

        if (link.getAttribute('href').substring(1) === defaultActiveSectionKey) {
        }
    });

    if (contentSections[defaultActiveSectionKey]) {
        contentSections[defaultActiveSectionKey].style.display = 'block';
    }
    Object.keys(contentSections).forEach(key => {
        if (key !== defaultActiveSectionKey && contentSections[key]) {
            contentSections[key].style.display = 'none';
        }
    });

    const dashboardAlerts = document.querySelectorAll('.user-dashboard-alert');
    if (dashboardAlerts.length > 0) {
        dashboardAlerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.display = 'none';
            }, 5000); 
        });
    }
});